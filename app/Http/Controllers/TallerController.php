<?php

namespace App\Http\Controllers;

use App\Http\Requests\Taller\StoreTallerRequest;
use App\Http\Requests\Taller\UpdateTallerRequest;
use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TallerController extends Controller
{
    private const ORDENES = [
        'nombre',
        'categoria',
        'docente',
        'horario',
        'precio',
        'inscriptos',
    ];

    public function index(Request $request): View
    {
        $busqueda = $request->query('q');
        $busqueda = is_string($busqueda) ? trim($busqueda) : '';

        $orden = $request->query('orden');
        $orden = is_string($orden) && in_array($orden, self::ORDENES, true) ? $orden : 'nombre';

        $direccion = $request->query('direccion') === 'desc' ? 'desc' : 'asc';

        $consulta = Taller::query()
            ->with('docente')
            ->withCount('inscripciones');

        if ($busqueda !== '') {
            $consulta->where('nombre', 'like', '%'.$busqueda.'%');
        }

        $this->aplicarOrden($consulta, $orden, $direccion);

        return view('talleres.index', [
            'talleres' => $consulta->get(),
            'busqueda' => $busqueda,
            'orden' => $orden,
            'direccion' => $direccion,
        ]);
    }

    public function create(): View
    {
        return view('talleres.create', $this->datosFormulario());
    }

    public function store(StoreTallerRequest $request): RedirectResponse
    {
        $datos = $request->validated();
        unset($datos['imagen']);

        if ($request->hasFile('imagen')) {
            $datos['imagen_archivo'] = $request->file('imagen')->store('subidas', 'talleres');
        }

        Taller::create($datos);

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
        $datos = $request->validated();
        unset($datos['imagen']);

        if ($request->hasFile('imagen')) {
            $this->eliminarImagenSubida($taller);
            $datos['imagen_archivo'] = $request->file('imagen')->store('subidas', 'talleres');
        }

        $taller->update($datos);

        return redirect()
            ->route('gestion.talleres.index')
            ->with('status', 'El taller se actualizó correctamente.');
    }

    public function destroy(Taller $taller): RedirectResponse
    {
        if ($taller->tieneInscripciones()) {
            return back()->with('error', 'No se puede eliminar un taller con inscriptos.');
        }

        $this->eliminarImagenSubida($taller);
        $taller->delete();

        return redirect()
            ->route('gestion.talleres.index')
            ->with('status', 'El taller se eliminó correctamente.');
    }

    private function aplicarOrden(Builder $consulta, string $orden, string $direccion): void
    {
        match ($orden) {
            'categoria' => $consulta->orderBy('talleres.categoria', $direccion),
            'docente' => $consulta->orderBy(
                Docente::query()
                    ->select('nombre')
                    ->whereColumn('docentes.id', 'talleres.docente_id'),
                $direccion,
            ),
            'horario' => $consulta
                ->orderByRaw($this->expresionDiaSemana().' '.$direccion)
                ->orderBy('talleres.hora_inicio', $direccion),
            'precio' => $consulta->orderBy('talleres.precio', $direccion),
            'inscriptos' => $consulta->orderBy('inscripciones_count', $direccion),
            default => $consulta->orderBy('talleres.nombre', $direccion),
        };

        if ($orden !== 'nombre') {
            $consulta->orderBy('talleres.nombre');
        }

        $consulta->orderBy('talleres.id');
    }

    private function expresionDiaSemana(): string
    {
        $casos = collect(Taller::DIAS)
            ->map(fn (string $dia, int $indice): string => "WHEN '{$dia}' THEN ".($indice + 1))
            ->implode(' ');

        return "CASE talleres.dia_semana {$casos} ELSE 99 END";
    }

    private function eliminarImagenSubida(Taller $taller): void
    {
        $archivo = $taller->imagen_archivo;

        if (! is_string($archivo) || ! str_starts_with($archivo, 'subidas/')) {
            return;
        }

        Storage::disk('talleres')->delete($archivo);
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
