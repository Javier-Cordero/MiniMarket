<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $proveedores = Proveedor::query()
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('documento', 'like', "%{$busqueda}%")
                        ->orWhere('contacto', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%");
                });
            })
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('proveedores.index', compact('proveedores', 'busqueda', 'estado'));
    }

    public function create(): View
    {
        return view('proveedores.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $proveedor = DB::transaction(function () use ($data, $request): Proveedor {
            $proveedor = Proveedor::create([
                'nombre' => $data['nombre'],
                'documento' => $data['documento'],
                'telefono' => $data['telefono'] ?? null,
                'correo' => $data['correo'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'contacto' => $data['contacto'] ?? null,
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'proveedor',
                'CREAR',
                $proveedor->id_proveedor,
                null,
                $this->datosAuditoria($proveedor),
                'Registro de proveedor'
            );

            return $proveedor;
        });

        return redirect()
            ->route('proveedores.show', $proveedor)
            ->with('status', 'Proveedor registrado correctamente.');
    }

    public function show(Proveedor $proveedor): View
    {
        $proveedor->load([
            'ordenesCompra' => fn ($query) => $query->latest('fecha_emision')->limit(10),
            'recepciones' => fn ($query) => $query->latest('fecha_hora')->limit(10),
            'productos' => fn ($query) => $query->orderBy('nombre'),
        ]);

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, Proveedor $proveedor): RedirectResponse
    {
        $data = $this->validatedData($request, $proveedor);

        DB::transaction(function () use ($data, $proveedor, $request): void {
            $anteriores = $this->datosAuditoria($proveedor);

            $proveedor->fill([
                'nombre' => $data['nombre'],
                'documento' => $data['documento'],
                'telefono' => $data['telefono'] ?? null,
                'correo' => $data['correo'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'contacto' => $data['contacto'] ?? null,
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'proveedor',
                'ACTUALIZAR',
                $proveedor->id_proveedor,
                $anteriores,
                $this->datosAuditoria($proveedor),
                'Actualización de proveedor'
            );
        });

        return redirect()
            ->route('proveedores.show', $proveedor)
            ->with('status', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Request $request, Proveedor $proveedor): RedirectResponse
    {
        DB::transaction(function () use ($proveedor, $request): void {
            $anteriores = $this->datosAuditoria($proveedor);

            $proveedor->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'proveedor',
                'DESACTIVAR',
                $proveedor->id_proveedor,
                $anteriores,
                $this->datosAuditoria($proveedor),
                'Desactivación de proveedor'
            );
        });

        return redirect()
            ->route('proveedores.index')
            ->with('status', 'Proveedor desactivado. Sus compras anteriores se conservan.');
    }

    public function activar(Request $request, Proveedor $proveedor): RedirectResponse
    {
        DB::transaction(function () use ($proveedor, $request): void {
            $anteriores = $this->datosAuditoria($proveedor);

            $proveedor->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'proveedor',
                'ACTIVAR',
                $proveedor->id_proveedor,
                $anteriores,
                $this->datosAuditoria($proveedor),
                'Reactivación de proveedor'
            );
        });

        return redirect()
            ->route('proveedores.show', $proveedor)
            ->with('status', 'Proveedor activado correctamente.');
    }

    private function validatedData(Request $request, ?Proveedor $proveedor = null): array
    {
        $documentoUnico = Rule::unique('proveedor', 'documento');

        if ($proveedor) {
            $documentoUnico->ignore($proveedor->id_proveedor, 'id_proveedor');
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'documento' => ['required', 'string', 'max:50', $documentoUnico],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'contacto' => ['nullable', 'string', 'max:150'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function datosAuditoria(Proveedor $proveedor): array
    {
        return Arr::except($proveedor->getAttributes(), ['creado_en']);
    }
}
