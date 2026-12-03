<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\UnidadMedida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UnidadMedidaController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $unidades = UnidadMedida::query()
            ->withCount('productos')
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('abreviatura', 'like', "%{$busqueda}%");
                });
            })
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('unidades.index', compact('unidades', 'busqueda', 'estado'));
    }

    public function create(): View
    {
        return view('unidades.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $unidad = DB::transaction(function () use ($data, $request): UnidadMedida {
            $unidad = UnidadMedida::create([
                'nombre' => $data['nombre'],
                'abreviatura' => $data['abreviatura'] ?? null,
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'unidad_medida',
                'CREAR',
                $unidad->id_unidad,
                null,
                $this->datosAuditoria($unidad),
                'Registro de unidad de medida'
            );

            return $unidad;
        });

        return redirect()
            ->route('unidades.index')
            ->with('status', 'Unidad de medida creada correctamente.');
    }

    public function edit(UnidadMedida $unidad): View
    {
        return view('unidades.edit', compact('unidad'));
    }

    public function update(Request $request, UnidadMedida $unidad): RedirectResponse
    {
        $data = $this->validatedData($request, $unidad);

        DB::transaction(function () use ($unidad, $data, $request): void {
            $anteriores = $this->datosAuditoria($unidad);

            $unidad->fill([
                'nombre' => $data['nombre'],
                'abreviatura' => $data['abreviatura'] ?? null,
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'unidad_medida',
                'ACTUALIZAR',
                $unidad->id_unidad,
                $anteriores,
                $this->datosAuditoria($unidad),
                'Actualización de unidad de medida'
            );
        });

        return redirect()
            ->route('unidades.index')
            ->with('status', 'Unidad de medida actualizada correctamente.');
    }

    public function destroy(Request $request, UnidadMedida $unidad): RedirectResponse
    {
        DB::transaction(function () use ($unidad, $request): void {
            $anteriores = $this->datosAuditoria($unidad);

            $unidad->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'unidad_medida',
                'DESACTIVAR',
                $unidad->id_unidad,
                $anteriores,
                $this->datosAuditoria($unidad),
                'Desactivación de unidad de medida'
            );
        });

        return redirect()
            ->route('unidades.index')
            ->with('status', 'Unidad desactivada. Los productos conservan su asignación.');
    }

    public function activar(Request $request, UnidadMedida $unidad): RedirectResponse
    {
        DB::transaction(function () use ($unidad, $request): void {
            $anteriores = $this->datosAuditoria($unidad);

            $unidad->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'unidad_medida',
                'ACTIVAR',
                $unidad->id_unidad,
                $anteriores,
                $this->datosAuditoria($unidad),
                'Reactivación de unidad de medida'
            );
        });

        return redirect()
            ->route('unidades.index')
            ->with('status', 'Unidad de medida activada correctamente.');
    }

    private function validatedData(Request $request, ?UnidadMedida $unidad = null): array
    {
        $nombreUnico = Rule::unique('unidad_medida', 'nombre');

        if ($unidad) {
            $nombreUnico->ignore($unidad->id_unidad, 'id_unidad');
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:50', $nombreUnico],
            'abreviatura' => ['nullable', 'string', 'max:10'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function datosAuditoria(UnidadMedida $unidad): array
    {
        return Arr::except($unidad->getAttributes(), ['creado_en']);
    }
}
