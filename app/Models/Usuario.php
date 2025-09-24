<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = "usuarios";
    protected $primaryKey = "usuario_id";
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'tipo',
    ];
}
