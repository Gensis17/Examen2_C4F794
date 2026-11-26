<?php

namespace App\Models;

use Database\Factories\SalidaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Parte de la composición Tour ◆1 —— 0..* Salida.
 *
 * Reserva 0..* ——> 1..* Salida es navegable SOLO de Reserva hacia Salida,
 * por eso este modelo NO define un método reservas().
 */
class Salida extends Model
{
    /** @use HasFactory<SalidaFactory> */
    use HasFactory;

    protected $table = 'salidas';

    /** @var list<string> */
    protected $fillable = ['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cupos_disponibles' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Tour, $this>
     */
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Salida 0..* ——> 0..1 Guia (navegable solo hacia Guia).
     *
     * @return BelongsTo<Guia, $this>
     */
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }
}
