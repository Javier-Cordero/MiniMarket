<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $categorias = Categoria::query()
            ->withCount('productos')
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('descripcion', 'like', "%{$busqueda}%");
                });
            })
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'busqueda', 'estado'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $categoria = DB::transaction(function () use ($data, $request): Categoria {
            $categoria = Categoria::create([
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'categoria',
                'CREAR',
                $categoria->id_categoria,
                null,
                $this->datosAuditoria($categoria),
                'Registro de categoría'
            );

            return $categoria;
        });

        return redirect()
            ->route('categorias.show', $categoria)
            ->with('status', 'Categoría creada correctamente.');
    }

    public function show(Categoria $categoria): View
    {
        $categoria->loadCount('productos');

        $productos = $categoria->productos()
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(10);

        return view('categorias.show', compact('categoria', 'productos'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $data = $this->validatedData($request, $categoria);

        DB::transaction(function () use ($categoria, $data, $request): void {
            $anteriores = $this->datosAuditoria($categoria);

            $categoria->fill([
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'categoria',
                'ACTUALIZAR',
                $categoria->id_categoria,
                $anteriores,
                $this->datosAuditoria($categoria),
                'Actualización de categoría'
            );
        });

        return redirect()
            ->route('categorias.show', $categoria)
            ->with('status', 'Categoría actualizada correctamente.');
    }

    public function destroy(Request $request, Categoria $categoria): RedirectResponse
    {
        DB::transaction(function () use ($categoria, $request): void {
            $anteriores = $this->datosAuditoria($categoria);

            $categoria->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'categoria',
                'DESACTIVAR',
                $categoria->id_categoria,
                $anteriores,
                $this->datosAuditoria($categoria),
                'Desactivación de categoría'
            );
        });

        return redirect()
            ->route('categorias.index')
            ->with('status', 'Categoría desactivada. Los productos conservan su asignación.');
    }

    public function activar(Request $request, Categoria $categoria): RedirectResponse
    {
        DB::transaction(function () use ($categoria, $request): void {
            $anteriores = $this->datosAuditoria($categoria);

            $categoria->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'categoria',
                'ACTIVAR',
                $categoria->id_categoria,
                $anteriores,
                $this->datosAuditoria($categoria),
                'Reactivación de categoría'
            );
        });

        return redirect()
            ->route('categorias.show', $categoria)
            ->with('status', 'Categoría activada correctamente.');
    }

    private function validatedData(Request $request, ?Categoria $categoria = null): array
    {
        $nombreUnico = Rule::unique('categoria', 'nombre');

        if ($categoria) {
            $nombreUnico->ignore($categoria->id_categoria, 'id_categoria');
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', $nombreUnico],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function datosAuditoria(Categoria $categoria): array
    {
        return Arr::except($categoria->getAttributes(), ['creado_en']);
    }
}
