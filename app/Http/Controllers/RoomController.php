<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function index()
    {
        try {
            $rooms = Room::with('room_type:id,tipo_habitacion', 'room_state:id,estado')
                ->where('estado', '=', 1)
                ->paginate(5);
            return view('rooms.index', compact('rooms'));
        } catch (\Exception $e) {
            Log::error("Error inesperado: " . $e->getMessage());
            return view('rooms.index', [
                "rooms" => collect(),
                "error" => "Error inesperado, Intenta de nuevo mas tarde por favor"
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    // /**
    //  * Display the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function show(Request $request)
    {
        // dd($request->all());
        if ($request->has('room_type') && $request->has('checkin') && $request->has('checkout')) {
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

            // return view('rooms.search_results');
            return view('rooms.index', compact('rooms'));
            // return redirect()->route('rooms.index')->with(['rooms' => $rooms]);
        }

        $room_type = $request->input('room_type');
        $rooms = Room::With(['room_type', 'room_state'])
            ->whereHas('room_state', function ($query) {
                $query->where('estado', 'Libre');
            })->whereHas('room_type', function ($query) use ($room_type) {
                $query->where('tipo_habitacion', $room_type);
            })
            ->paginate();

        return view('rooms.index', compact('rooms'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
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
