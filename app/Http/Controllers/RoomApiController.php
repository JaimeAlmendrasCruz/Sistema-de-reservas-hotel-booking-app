<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class RoomApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $rooms = Room::with('room_type:id,tipo_habitacion', 'room_state:id,estado')
                ->paginate(10);
            return response()->json($rooms);
        } catch (\Exception $e) {
            Log::error("Error inesperado: " . $e->getMessage());
            return response()->json(["error" => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:10',
            'capacidad' => 'required|integer|min:1',
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'fotosURL' => 'nullable|string',
            'tipo_habitacionId' => 'required|exists:room_types,id',
            'estado' => 'required|exists:room_states,id',
        ]);

        try {
            $room = Room::create($request->all());
            return response()->json($room, 201);
        } catch (\Exception $e) {
            Log::error("Error al crear habitación: " . $e->getMessage());
            return response()->json(['error' => 'Error al crear habitación'], 500);
        }
    }

    // /**
    //  * Display the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function show(Request $request)
    {
        $request->validate([
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'room_type' => 'required|in:individual,doble,matrimonial,suite',
        ]);

        $checkin = Carbon::parse($request->input('checkin'));
        $checkout = Carbon::parse($request->input('checkout'));
        $nights = $checkin->diffInDays($checkout);
        $room_type = $request->input('room_type');

        $rooms = Room::With(['room_type', 'room_state'])
            ->whereHas('room_state', function ($query) {
                $query->where('estado', 'Libre');
            })->whereHas('room_type', function ($query) use ($room_type) {
                $query->where('tipo_habitacion', $room_type);
            })
            ->paginate();

        return response()->json($rooms);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo' => 'required|string|max:10',
            'capacidad' => 'required|integer|min:1',
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'fotosURL' => 'nullable|string',
            'tipo_habitacionId' => 'required|exists:room_types,id',
            'estado' => 'required|exists:room_states,id',
        ]);

        try {
            $room = Room::findOrFail($id);
            $room->update($request->all());
            return response()->json($room);
        } catch (\Exception $e) {
            Log::error("Error al actualizar habitación: " . $e->getMessage());
            return response()->json(['error' => 'Error al actualizar habitación'], 500);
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
        try {
            $room = Room::findOrFail($id);
            $room->delete();
            return response()->json(['message' => 'Habitación eliminada']);
        } catch (\Exception $e) {
            Log::error("Error al eliminar habitación: " . $e->getMessage());
            return response()->json(['error' => 'Error al eliminar habitación'], 500);
        }
    }
}
