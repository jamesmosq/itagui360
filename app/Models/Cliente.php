<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
     protected $filable = ['dni','nombre','apellido','telefono','email','direccion'];
}
