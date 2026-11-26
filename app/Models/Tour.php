<?php

namespace App\Models;

use Database\Factories\TourFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tour ◆1 —— 0..* Salida (composición, bidireccional).
 */
class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasFactory;

    protected $table = 'tours';

    /** @var list<string> */
    protected $fillable = ['nombre', 'precio_por_persona', 'duracion_horas'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio_por_persona' => 'decimal:2',
            'duracion_horas' => 'integer',
        ];
    }

    /**
     * @return HasMany<Salida, $this>
     */
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class);
    }
}
