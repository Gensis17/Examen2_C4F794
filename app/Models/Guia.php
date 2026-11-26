<?php

namespace App\Models;

use Database\Factories\GuiaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Salida 0..* ——> 0..1 Guia.
 *
 * La asociación es navegable SOLO de Salida hacia Guia, por eso este modelo
 * NO define un método salidas(): el Guia no conoce sus salidas.
 */
class Guia extends Model
{
    /** @use HasFactory<GuiaFactory> */
    use HasFactory;

    protected $table = 'guias';

    /** @var list<string> */
    protected $fillable = ['nombre', 'telefono'];
}
