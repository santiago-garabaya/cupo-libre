<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Taller\StoreTallerRequest;
use App\Http\Requests\Taller\UpdateTallerRequest;
use App\Models\Taller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TallerController extends Controller
{
    public function index(): JsonResponse
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('nombre')
            ->get()
            ->each(fn (Taller $taller) => $taller->append('cupos_disponibles'));

        return response()->json(['data' => $talleres]);
    }

    public function show(Taller $taller): JsonResponse
    {
        return response()->json(['data' => $this->conRelaciones($taller)]);
    }

    public function store(StoreTallerRequest $request): JsonResponse
    {
        $taller = Taller::create($request->validated());

        return response()->json(['data' => $this->conRelaciones($taller)], 201);
    }

    public function update(UpdateTallerRequest $request, Taller $taller): JsonResponse
    {
        $taller->update($request->validated());

        return response()->json(['data' => $this->conRelaciones($taller)]);
    }

    public function destroy(Taller $taller): JsonResponse|Response
    {
        if ($taller->tieneInscripciones()) {
            return response()->json([
                'message' => 'No se puede eliminar un taller con inscripciones.',
            ], 409);
        }

        $taller->delete();

        return response()->noContent();
    }

    private function conRelaciones(Taller $taller): Taller
    {
        return $taller->load('docente')->loadCount('inscripciones')->append('cupos_disponibles');
    }
}
