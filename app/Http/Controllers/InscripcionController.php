<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inscripcion\StoreInscripcionRequest;
use App\Models\Inscripcion;
use App\Models\Taller;
use App\Services\InscripcionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InscripcionController extends Controller
{
    public function __construct(private readonly InscripcionService $inscripcionService) {}

    public function store(StoreInscripcionRequest $request, Taller $taller): RedirectResponse
    {
        $this->inscripcionService->crear($taller, $request->validated());

        return redirect()
            ->route('talleres.show', $taller)
            ->with('status', 'Tu inscripción se registró correctamente.');
    }

    public function index(Taller $taller): View
    {
        $inscripciones = $taller->inscripciones()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('inscripciones.index', [
            'taller' => $taller,
            'inscripciones' => $inscripciones,
        ]);
    }

    public function destroy(Inscripcion $inscripcion): RedirectResponse
    {
        $taller = $inscripcion->taller;

        $inscripcion->delete();

        return redirect()
            ->route('gestion.talleres.inscripciones.index', $taller)
            ->with('status', 'La inscripción se canceló correctamente.');
    }
}
