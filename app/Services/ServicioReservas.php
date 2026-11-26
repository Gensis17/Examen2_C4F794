<?php

namespace App\Services;

use App\Exceptions\CuposInsuficientesException;
use App\Models\ItemReserva;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Support\Facades\DB;

class ServicioReservas
{
    /**
     * Crea una reserva con sus ítems de forma atómica (todo o nada).
     *
     * Concurrencia: si dos clientes reservan los últimos cupos a la vez, la fila de la
     * salida se bloquea (lockForUpdate) y el descuento es un UPDATE condicionado
     * (cupos_disponibles >= cantidad). Solo uno logra afectar la fila; al otro le
     * afecta 0 filas, se lanza CuposInsuficientesException y su transacción se revierte.
     *
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $items
     */
    public function reservar(int $clienteId, array $items): Reserva
    {
        return DB::transaction(function () use ($clienteId, $items): Reserva {
            // Bloquear siempre en el mismo orden (por salida_id) evita interbloqueos.
            $items = collect($items)->sortBy('salida_id')->values();

            $reserva = Reserva::create([
                'cliente_id' => $clienteId,
                'fecha' => now(),
                'total' => 0,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $salidaId = (int) $item['salida_id'];
                $cantidad = (int) $item['cantidad_personas'];

                $salida = Salida::with('tour')->lockForUpdate()->findOrFail($salidaId);

                $afectadas = Salida::whereKey($salidaId)
                    ->where('cupos_disponibles', '>=', $cantidad)
                    ->decrement('cupos_disponibles', $cantidad);

                if ($afectadas === 0) {
                    throw new CuposInsuficientesException(
                        "La salida {$salidaId} no tiene cupos suficientes para {$cantidad} persona(s)."
                    );
                }

                $precioUnitario = $salida->tour->precio_por_persona;

                ItemReserva::create([
                    'reserva_id' => $reserva->id,
                    'salida_id' => $salidaId,
                    'cantidad_personas' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                ]);

                $total += $cantidad * (float) $precioUnitario;
            }

            $reserva->update(['total' => $total]);

            return $reserva->load('items');
        });
    }
}
