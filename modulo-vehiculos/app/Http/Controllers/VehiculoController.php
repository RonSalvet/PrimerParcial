<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    /**
     * Muestra el listado de vehículos.
     */
    public function index()
    {
        $vehiculos = Vehiculo::all();
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Muestra el formulario de registro.
     */
    public function create()
    {
        return view('vehiculos.create');
    }

    /**
     * Guarda un nuevo vehículo en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'placa'  => 'required',
            'marca'  => 'required',
            'modelo' => 'required',
            'anio'   => 'required|integer',
            'color'  => 'required',
        ]);

        Vehiculo::create($request->all());

        return redirect()->route('vehiculos.index')
                         ->with('success', 'Vehículo registrado correctamente');
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Vehiculo $vehiculo)
    {
        return view('vehiculos.edit', compact('vehiculo'));
    }

    /**
     * Actualiza el vehículo seleccionado.
     */
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $request->validate([
            'placa'  => 'required',
            'marca'  => 'required',
            'modelo' => 'required',
            'anio'   => 'required|integer',
            'color'  => 'required',
        ]);

        $vehiculo->update($request->all());

        return redirect()->route('vehiculos.index')
                         ->with('success', 'Vehículo actualizado correctamente');
    }

    /**
     * Elimina el vehículo seleccionado.
     */
    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->delete();

        return redirect()->route('vehiculos.index')
                         ->with('success', 'Vehículo eliminado correctamente');
    }
}
