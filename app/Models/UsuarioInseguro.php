<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioInseguro extends Model
{
    protected $table = 'usuarios_inseguros';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
