<?php

namespace App\Http\Controllers;

use App\Models\Taller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaginaController extends Controller
{
    private const CONTACTO = [
        'direccion' => 'Av. Corrientes 2039, CABA, Argentina',
        'telefono' => '(+54 11) 5032-0076',
        'email' => 'contacto@davinci.edu.ar',
        'horarios' => [
            'Lunes a viernes' => '09:00 a 20:00',
            'Sábados' => '09:00 a 13:00',
        ],
    ];

    public function inicio(): View
    {
        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->orderBy('nombre')
            ->limit(3)
            ->get();

        return view('paginas.inicio', [
            'talleres' => $talleres,
            'heroImagenes' => $this->imagenesHero(),
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function imagenesHero(): array
    {
        $directorio = public_path('img/hero');

        if (! is_dir($directorio)) {
            return [];
        }

        $archivos = glob($directorio.'/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];
        usort($archivos, 'strnatcasecmp');

        return array_map(
            fn (string $ruta): string => asset('img/hero/'.basename($ruta)),
            $archivos,
        );
    }

    public function talleres(Request $request): View
    {
        $categoriaActual = $request->query('categoria');

        if (! is_string($categoriaActual) || ! in_array($categoriaActual, Taller::CATEGORIAS, true)) {
            $categoriaActual = null;
        }

        $talleres = Taller::with('docente')
            ->withCount('inscripciones')
            ->when($categoriaActual, fn ($consulta) => $consulta->where('categoria', $categoriaActual))
            ->orderBy('nombre')
            ->get();

        $categorias = Taller::query()
            ->distinct()
            ->orderBy('categoria')
            ->pluck('categoria');

        return view('paginas.talleres', [
            'talleres' => $talleres,
            'categorias' => $categorias,
            'categoriaActual' => $categoriaActual,
        ]);
    }

    public function taller(Taller $taller): View
    {
        $taller->load('docente')->loadCount('inscripciones');

        return view('paginas.taller', ['taller' => $taller]);
    }

    public function contacto(): View
    {
        return view('paginas.contacto', ['contacto' => self::CONTACTO]);
    }
}
