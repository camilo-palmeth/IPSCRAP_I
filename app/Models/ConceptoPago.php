<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConceptoPago extends Model
{
    protected $table = 'concepto_pago';
    protected $primaryKey = 'id_concepto_pago';
    public $timestamps = false;

    protected $fillable = ['nombre_concepto', 'descripcion'];
}
