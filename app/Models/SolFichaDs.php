<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolFichaDs extends Model
{
    use HasFactory;

    protected $table = 'sol_ficha_ds';
    
    protected $primaryKey = 'id';

    protected $fillable = [
    'nivel_estudios_padre',
    'nivel_estudios_madre',
    'con_quien_vives',
    'ingresos_padre',
    'ingresos_madre',
    'ingresos_hermano',
    'ingresos_propios',
    'total_ingresos',
    'ocupacion_padre',
    'ocupacion_madre',
    'de_quien_dependes',
    'casa_vives',
    'cuartos_casa'
     
    ];
}
