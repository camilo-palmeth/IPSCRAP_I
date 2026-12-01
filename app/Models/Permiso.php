<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Solo lectura: los permisos los define la base de datos. */
class Permiso extends Model
{
    protected $table = 'permiso';
    protected $primaryKey = 'id_permiso';
    public $timestamps = false;
}
