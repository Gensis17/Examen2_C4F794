<?php

use App\Models\Cliente;
use App\Models\ItemReserva;
use App\Models\Reserva;
use App\Models\Salida;
use App\Models\Tour;

it('crea una reserva válida con dos salidas', function () {
    $cliente = Cliente::factory()->create();
    $tourA = Tour::factory()->create(['precio_por_persona' => 25000]);
    $tourB = Tour::factory()->create(['precio_por_persona' => 15000]);
    $salidaA = Salida::factory()->for($tourA)->create(['cupos_disponibles' => 10]);
    $salidaB = Salida::factory()->for($tourB)->create(['cupos_disponibles' => 5]);

    $response = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 3],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 2],
        ],
    ]);

    $response->assertCreated();

    expect(Reserva::count())->toBe(1)
        ->and(ItemReserva::count())->toBe(2)
        ->and((float) Reserva::first()->total)->toBe(105000.0)
        ->and((float) ItemReserva::where('salida_id', $salidaA->id)->value('precio_unitario'))->toBe(25000.0)
        ->and((float) ItemReserva::where('salida_id', $salidaB->id)->value('precio_unitario'))->toBe(15000.0)
        ->and($salidaA->fresh()->cupos_disponibles)->toBe(7)
        ->and($salidaB->fresh()->cupos_disponibles)->toBe(3);
});

it('revierte toda la reserva si una salida no tiene cupos suficientes', function () {
    $cliente = Cliente::factory()->create();
    $salidaA = Salida::factory()->create(['cupos_disponibles' => 10]);
    $salidaB = Salida::factory()->create(['cupos_disponibles' => 1]);

    $response = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $salidaA->id, 'cantidad_personas' => 3],
            ['salida_id' => $salidaB->id, 'cantidad_personas' => 2],
        ],
    ]);

    $response->assertStatus(422)->assertJsonValidationErrors('items');

    expect(Reserva::count())->toBe(0)
        ->and(ItemReserva::count())->toBe(0)
        ->and($salidaA->fresh()->cupos_disponibles)->toBe(10)
        ->and($salidaB->fresh()->cupos_disponibles)->toBe(1);
});
