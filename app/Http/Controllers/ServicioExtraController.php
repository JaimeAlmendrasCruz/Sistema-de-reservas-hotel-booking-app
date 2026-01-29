<?php

namespace App\Http\Controllers;

use App\Models\ServicioExtra;
use Illuminate\Http\Request;

class ServicioExtraController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    public function index()
    {
        $extra_services = ServicioExtra::all();

        return view('extra_services.index', compact('extra_services'));
    }

    // /**
    //  * Show the form for creating a new resource.
    //  *
    //  * @return \Illuminate\Http\Response
    //  */
    public function create()
    {
        return view('extra_services.create');
    }

    // /**
    //  * Store a newly created resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @return \Illuminate\Http\Response
    //  */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_servicio' => 'required|max:30',
            'precio' => 'required',
            'descripcion' => 'required|max:255',
        ]);

        ServicioExtra::create($validated);

        return redirect()->route('servicios_extras.index')
            ->with('success', 'Post creado exitosamente');
    }

    // /**
    //  * Display the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function show(ServicioExtra $servicios_extra)
    {
        return view('extra_service.show', compact('servicios_extra'));
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function edit(ServicioExtra $servicios_extra)
    {
        // dd($servicios_extra);
        return view('extra_services.edit', compact('servicios_extra'));
    }

    // /**
    //  * Update the specified resource in storage.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function update(Request $request, ServicioExtra $servicios_extra)
    {
        $validated = $request->validate([
            'nombre_servicio' => 'required|max:30',
            'precio' => 'required',
            'descripcion' => 'required|max:255',
        ]);

        $servicios_extra->update($validated);

        return redirect()->route('servicios_extras.index')
            ->with('success', 'Post actualizado exitosamente');
    }

    // /**
    //  * Remove the specified resource from storage.
    //  *
    //  * @param  int  $id
    //  * @return \Illuminate\Http\Response
    //  */
    public function destroy(ServicioExtra $servicios_extra)
    {
        $servicios_extra->delete();

        return redirect()->route('servicios_extras.index')
            ->with('success', 'Post eliminado exitosamente');
    }
}
