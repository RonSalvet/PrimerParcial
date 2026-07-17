<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    /**
     * Campos que se pueden asignar masivamente
     * (necesario para Vehiculo::create() y $vehiculo->update())
     */
    protected $fillable = ['placa', 'marca', 'modelo', 'anio', 'color'];
}
