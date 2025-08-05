<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingInfo extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'imagen_url',
        'boton_texto',
        'boton_url',
    ];
}
