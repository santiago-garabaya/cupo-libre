<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inscripcion\StoreInscripcionRequest;
use App\Models\Taller;
use App\Services\InscripcionService;
use Illuminate\Http\JsonResponse;

class InscripcionController extends Controller
{
    public function __construct(private readonly InscripcionService $inscripcionService) {}

    public function store(StoreInscripcionRequest $request, Taller $taller): JsonResponse
    {
        $inscripcion = $this->inscripcionService->crear($taller, $request->validated());

        $taller->refresh()->loadCount('inscripciones')->append('cupos_disponibles');

        return response()->json([
            'data' => $inscripcion,
            'taller' => $taller,
        ], 201);
    }
}
