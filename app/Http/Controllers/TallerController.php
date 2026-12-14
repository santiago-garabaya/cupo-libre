<?php

namespace App\Http\Controllers;

use App\Http\Requests\Taller\StoreTallerRequest;
use App\Http\Requests\Taller\UpdateTallerRequest;
use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TallerController extends Controller
{
    public function index(): View
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('nombre')
            ->get();

        return view('talleres.index', ['talleres' => $talleres]);
    }

    public function create(): View
    {
        return view('talleres.create', $this->datosFormulario());
    }

    public function store(StoreTallerRequest $request): RedirectResponse
    {
        Taller::create($request->validated());

        return redirect()
            ->route('gestion.talleres.index')
            ->with('status', 'El taller se creó correctamente.');
    }

    public function edit(Taller $taller): View
    {
        return view('talleres.edit', [
            'taller' => $taller,
            ...$this->datosFormulario(),
        ]);
    }

    public function update(UpdateTallerRequest $request, Taller $taller): RedirectResponse
    {
        $taller->update($request->validated());

        return redirect()
            ->route('gestion.talleres.index')
            ->with('status', 'El taller se actualizó correctamente.');
    }

    public function destroy(Taller $taller): RedirectResponse
    {
        if ($taller->tieneInscripciones()) {
            return back()->with('error', 'No se puede eliminar un taller con inscriptos.');
        }

        $taller->delete();

        return redirect()
            ->route('gestion.talleres.index')
            ->with('status', 'El taller se eliminó correctamente.');
    }

    /**
     * @return array{docentes: Collection<int, Docente>, categorias: array<int, string>, dias: array<int, string>}
     */
    private function datosFormulario(): array
    {
        return [
            'docentes' => Docente::orderBy('nombre')->get(),
            'categorias' => Taller::CATEGORIAS,
            'dias' => Taller::DIAS,
        ];
    }
}
