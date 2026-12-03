<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Cliente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClienteController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');

        $clientes = Cliente::query()
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('documento', 'like', "%{$busqueda}%")
                        ->orWhere('telefono', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%");
                });
            })
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'busqueda', 'estado'));
    }

    public function create(): View
    {
        return view('clientes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $cliente = DB::transaction(function () use ($data, $request): Cliente {
            $cliente = Cliente::create([
                'nombre' => $data['nombre'],
                'documento' => $data['documento'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'correo' => $data['correo'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'cliente',
                'CREAR',
                $cliente->id_cliente,
                null,
                $this->datosAuditoria($cliente),
                'Registro de cliente'
            );

            return $cliente;
        });

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('status', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente): View
    {
        $cliente->load([
            'ventas' => fn ($query) => $query->with(['pagos.medioPago'])->latest('fecha_hora')->limit(15),
        ]);

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente): View
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente): RedirectResponse
    {
        $data = $this->validatedData($request, $cliente);

        DB::transaction(function () use ($data, $cliente, $request): void {
            $anteriores = $this->datosAuditoria($cliente);

            $cliente->fill([
                'nombre' => $data['nombre'],
                'documento' => $data['documento'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'correo' => $data['correo'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'cliente',
                'ACTUALIZAR',
                $cliente->id_cliente,
                $anteriores,
                $this->datosAuditoria($cliente),
                'Actualización de cliente'
            );
        });

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('status', 'Cliente actualizado correctamente.');
    }

    public function destroy(Request $request, Cliente $cliente): RedirectResponse
    {
        DB::transaction(function () use ($cliente, $request): void {
            $anteriores = $this->datosAuditoria($cliente);

            $cliente->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'cliente',
                'DESACTIVAR',
                $cliente->id_cliente,
                $anteriores,
                $this->datosAuditoria($cliente),
                'Desactivación de cliente'
            );
        });

        return redirect()
            ->route('clientes.index')
            ->with('status', 'Cliente desactivado. Su historial de ventas se conserva.');
    }

    public function activar(Request $request, Cliente $cliente): RedirectResponse
    {
        DB::transaction(function () use ($cliente, $request): void {
            $anteriores = $this->datosAuditoria($cliente);

            $cliente->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'cliente',
                'ACTIVAR',
                $cliente->id_cliente,
                $anteriores,
                $this->datosAuditoria($cliente),
                'Reactivación de cliente'
            );
        });

        return redirect()
            ->route('clientes.show', $cliente)
            ->with('status', 'Cliente activado correctamente.');
    }

    private function validatedData(Request $request, ?Cliente $cliente = null): array
    {
        $documentoUnico = Rule::unique('cliente', 'documento');

        if ($cliente) {
            $documentoUnico->ignore($cliente->id_cliente, 'id_cliente');
        }

        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'documento' => ['nullable', 'string', 'max:50', $documentoUnico],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function datosAuditoria(Cliente $cliente): array
    {
        return Arr::except($cliente->getAttributes(), ['actualizado_en']);
    }
}
