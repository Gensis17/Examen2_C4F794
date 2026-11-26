<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservaRequest;
use App\Services\ServicioReservas;
use Illuminate\Http\JsonResponse;

class ReservaController extends Controller
{
    public function store(StoreReservaRequest $request, ServicioReservas $servicio): JsonResponse
    {
        $datos = $request->validated();

        $reserva = $servicio->reservar((int) $datos['cliente_id'], $datos['items']);

        return response()->json($reserva, 201);
    }
}
