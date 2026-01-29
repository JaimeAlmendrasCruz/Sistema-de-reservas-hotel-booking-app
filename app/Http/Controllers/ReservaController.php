<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use View;

class ReservaController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    public function index($userId = null)
    {
        $userId = $userId ?? auth()->id();

        $reservas = Reserva::with(['user', 'room'])
            ->where('usuarioId', $userId)
            ->orderBy('fecha_entrada', 'desc')
            ->get();

        // return view('profile.index', compact('reservas'));
        return response()->json($reservas);
    }

    // /**
    //  * Show the form for creating a new resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    public function create(Request $request)
    {
        // Obtener el ID de la habitación desde la URL
        $habitacionId = $request->input('room_id');

        $habitacion = Room::findOrFail($habitacionId);

        $usuario = auth()->user();

        return view('reservas.create', [
            'habitacion' => $habitacion,
            'usuario' => $usuario
        ]);
    }

    // /**
    //  * Store a newly created resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return \Illuminate\Http\Response
    //  */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'habitacionId' => 'required|exists:rooms,id',
            'usuarioId' => 'required|exists:users,id',
            'fecha_entrada' => 'required|date|after_or_equal:today',
            'fecha_salida' => 'required|date|after:fecha_entrada',
        ]);

        // Crear la reserva
        $reserva = new Reserva();
        $reserva->habitacionId = $request->habitacionId;
        $reserva->usuarioId = $request->usuarioId;
        $reserva->fecha_entrada = $request->fecha_entrada;
        $reserva->fecha_salida = $request->fecha_salida;
        $reserva->monto_total = $request->monto_total;
        $reserva->fecha_creacion = now();
        $reserva->estado_reserva = 1; // o el estado inicial que uses
        $reserva->save();

        // Actualizar estado de la habitación si es necesario
        $habitacion = Room::find($request->habitacionId);
        $habitacion->estado = 2; // o el estado correspondiente
        $habitacion->save();

        return redirect()->route('reservas.show', $reserva->id)
            ->with('success', 'Reserva creada exitosamente');
    }

    // /**
    //  * Display the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function show($id)
    {
        $reserva = Reserva::with(['user', 'room'])
            ->findOrFail($id);

        // Verificar autorización (usuario dueño o admin)
        if (auth()->id() != $reserva->usuarioId && !auth()->user()->isAdmin()) {
            abort(403, 'No tienes permiso para ver esta reserva');
        }

        return view('reservas.show', compact('reserva'));
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function edit($id)
    {
        $reserva = Reserva::with(['user', 'room', 'room.room_type'])->findOrFail($id);
        // $this->authorize('update', $reserva);

        $habitaciones = Room::with('room_type')->where('estado', 1)->get();

        return view('reservas.edit', compact('reserva', 'habitaciones'));
    }

    // /**
    //  * Update the specified resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function update(Request $request, $id)
    {
        // dd($request);
        if ($request->has('cancelar')) {
            return $this->cancelarReserva($id);
        }

        $validated = $request->validate([
            'habitacionId' => 'sometimes|required|exists:rooms,id',
            'fecha_entrada' => 'sometimes|required|date|after_or_equal:today',
            'fecha_salida' => 'sometimes|required|date|after:fecha_entrada',
        ]);


        try {
            $reserva = Reserva::findOrFail($id);
            // Recalcular el monto si cambian las fechas o la habitación
            if ($request->has('habitacionId') || $request->has('fecha_entrada') || $request->has('fecha_salida')) {
                $habitacionId = $request->has('habitacionId') ? $request->habitacionId : $reserva->habitacionId;
                $habitacion = Room::find($habitacionId);

                $fechaEntrada = $request->has('fecha_entrada')
                    ? Carbon::parse($request->fecha_entrada)
                    : Carbon::parse($reserva->fecha_entrada);

                $fechaSalida = $request->has('fecha_salida')
                    ? Carbon::parse($request->fecha_salida)
                    : Carbon::parse($reserva->fecha_salida);

                $dias = $fechaEntrada->diffInDays($fechaSalida);
                $validated['monto_total'] = $habitacion->precio * $dias;
            }

            $reserva->update($validated);
            return redirect()->route('reservas.show', $reserva->id)
                ->with('success', 'Reserva actualizada correctamente');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Error al actualizar la reserva: ' . $e->getMessage());
        }
    }

    public function cancelarReserva($id)
    {
        try {
            $reserva = Reserva::findOrFail($id);
            // dd($reserva);
            $habitacion = Room::find($reserva->habitacionId);
            $habitacion->estado = 1; // o el estado correspondiente
            $habitacion->save();

            $reserva->update(['estado_reserva' => 5]);

            return redirect()->route('profile.index')
                ->with('success', 'Reserva cancelada correctamente');
            // return redirect()->route('reservas.show', $reserva->id)
            //     ->with('success', 'Reserva cancelada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
