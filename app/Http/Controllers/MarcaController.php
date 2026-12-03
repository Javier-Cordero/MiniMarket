<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Marca;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MarcaController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $marcas = Marca::query()
            ->withCount('productos')
            ->when($busqueda !== '', fn ($query) => $query->where('nombre', 'like', "%{$busqueda}%"))
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('marcas.index', compact('marcas', 'busqueda', 'estado'));
    }

    public function create(): View
    {
        return view('marcas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $marca = DB::transaction(function () use ($data, $request): Marca {
            $marca = Marca::create([
                'nombre' => $data['nombre'],
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'marca',
                'CREAR',
                $marca->id_marca,
                null,
                $this->datosAuditoria($marca),
                'Registro de marca'
            );

            return $marca;
        });

        return redirect()
            ->route('marcas.index')
            ->with('status', 'Marca creada correctamente.');
    }

    public function edit(Marca $marca): View
    {
        return view('marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca): RedirectResponse
    {
        $data = $this->validatedData($request, $marca);

        DB::transaction(function () use ($marca, $data, $request): void {
            $anteriores = $this->datosAuditoria($marca);

            $marca->fill([
                'nombre' => $data['nombre'],
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'marca',
                'ACTUALIZAR',
                $marca->id_marca,
                $anteriores,
                $this->datosAuditoria($marca),
                'Actualización de marca'
            );
        });

        return redirect()
            ->route('marcas.index')
            ->with('status', 'Marca actualizada correctamente.');
    }

    public function destroy(Request $request, Marca $marca): RedirectResponse
    {
        DB::transaction(function () use ($marca, $request): void {
            $anteriores = $this->datosAuditoria($marca);

            $marca->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'marca',
                'DESACTIVAR',
                $marca->id_marca,
                $anteriores,
                $this->datosAuditoria($marca),
                'Desactivación de marca'
            );
        });

        return redirect()
            ->route('marcas.index')
            ->with('status', 'Marca desactivada. Los productos conservan su asignación.');
    }

    public function activar(Request $request, Marca $marca): RedirectResponse
    {
        DB::transaction(function () use ($marca, $request): void {
            $anteriores = $this->datosAuditoria($marca);

            $marca->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'marca',
                'ACTIVAR',
                $marca->id_marca,
                $anteriores,
                $this->datosAuditoria($marca),
                'Reactivación de marca'
            );
        });

        return redirect()
            ->route('marcas.index')
            ->with('status', 'Marca activada correctamente.');
    }

    private function validatedData(Request $request, ?Marca $marca = null): array
    {
        $nombreUnico = Rule::unique('marca', 'nombre');

        if ($marca) {
            $nombreUnico->ignore($marca->id_marca, 'id_marca');
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', $nombreUnico],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function datosAuditoria(Marca $marca): array
    {
        return Arr::except($marca->getAttributes(), ['creado_en']);
    }
}
