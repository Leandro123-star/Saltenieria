<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    use ValidatesRequests;

    protected function ok(string $mensaje = 'Operación exitosa', array $extra = []): JsonResponse
    {
        return response()->json(array_merge(['ok' => true, 'mensaje' => $mensaje], $extra));
    }

    protected function fail(string $mensaje, int $status = 400, array $extra = []): JsonResponse
    {
        return response()->json(array_merge(['ok' => false, 'mensaje' => $mensaje], $extra), $status);
    }
}
