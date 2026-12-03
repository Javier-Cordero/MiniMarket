<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\DetalleOrdenCompra;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrdenCompraController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');
        $proveedorId = (int) $request->input('id_proveedor', 0);

        $ordenes = OrdenCompra::query()
            ->with(['proveedor', 'usuario'])
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('numero', 'like', "%{$busqueda}%")
                        ->orWhereHas('proveedor', function ($query) use ($busqueda): void {
                            $query->where('nombre', 'like', "%{$busqueda}%")
                                ->orWhere('documento', 'like', "%{$busqueda}%");
                        });
                });
            })
            ->when($estado !== '', fn ($query) => $query->where('estado', $estado))
            ->when($proveedorId > 0, fn ($query) => $query->where('id_proveedor', $proveedorId))
            ->latest('fecha_emision')
            ->paginate(15)
            ->withQueryString();

        return view('compras.index', [
            'ordenes' => $ordenes,
            'busqueda' => $busqueda,
            'estado' => $estado,
            'proveedorId' => $proveedorId,
            'proveedores' => Proveedor::query()->orderBy('nombre')->get(),
        ]);
    }

    public function create(): View
    {
        return view('compras.create', $this->catalogos());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $orden = DB::transaction(function () use ($data, $request): OrdenCompra {
            $proveedor = $this->proveedorActivo((int) $data['id_proveedor']);
            $lineas = $this->lineasValidadas($data['detalles']);

            $orden = OrdenCompra::create([
                'id_proveedor' => $proveedor->id_proveedor,
                'id_usuario' => $request->user()->id_usuario,
                'numero' => $this->generarNumero(),
                'fecha_emision' => now(),
                'fecha_estimada' => $data['fecha_estimada'] ?? null,
                'estado' => 'PENDIENTE',
                'total' => array_sum(array_column($lineas, 'importe')),
                'observacion' => $data['observacion'] ?? null,
            ]);

            foreach ($lineas as $linea) {
                DetalleOrdenCompra::create([
                    'id_orden_compra' => $orden->id_orden_compra,
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                ]);
            }

            $this->registrarAuditoria(
                $request,
                'orden_compra',
                'CREAR',
                $orden->id_orden_compra,
                null,
                Arr::except($orden->getAttributes(), ['fecha_emision']),
                'Registro de orden de compra'
            );

            return $orden;
        });

        return redirect()
            ->route('compras.show', $orden)
            ->with('status', 'Orden de compra registrada en estado pendiente.');
    }

    public function show(OrdenCompra $compra): View
    {
        $compra->load([
            'proveedor',
            'usuario',
            'detalles.producto.unidadMedida',
            'recepciones' => fn ($query) => $query->latest('fecha_hora'),
        ]);

        return view('compras.show', compact('compra'));
    }

    public function edit(OrdenCompra $compra): View|RedirectResponse
    {
        if ($compra->estado !== 'PENDIENTE') {
            return redirect()
                ->route('compras.show', $compra)
                ->with('error', 'Solo se pueden modificar órdenes pendientes.');
        }

        $compra->load('detalles.producto.unidadMedida');

        return view('compras.edit', [
            'compra' => $compra,
            ...$this->catalogos(),
        ]);
    }

    public function update(Request $request, OrdenCompra $compra): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $request, $compra): void {
            $compra = OrdenCompra::query()->lockForUpdate()->findOrFail($compra->id_orden_compra);

            if ($compra->estado !== 'PENDIENTE') {
                throw ValidationException::withMessages([
                    'id_proveedor' => 'Solo se pueden modificar órdenes pendientes.',
                ]);
            }

            $proveedor = $this->proveedorActivo((int) $data['id_proveedor']);
            $lineas = $this->lineasValidadas($data['detalles']);
            $anteriores = Arr::except($compra->getAttributes(), ['fecha_emision']);

            $compra->detalles()->delete();

            $compra->fill([
                'id_proveedor' => $proveedor->id_proveedor,
                'fecha_estimada' => $data['fecha_estimada'] ?? null,
                'total' => array_sum(array_column($lineas, 'importe')),
                'observacion' => $data['observacion'] ?? null,
            ])->save();

            foreach ($lineas as $linea) {
                DetalleOrdenCompra::create([
                    'id_orden_compra' => $compra->id_orden_compra,
                    'id_producto' => $linea['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                ]);
            }

            $this->registrarAuditoria(
                $request,
                'orden_compra',
                'ACTUALIZAR',
                $compra->id_orden_compra,
                $anteriores,
                Arr::except($compra->getAttributes(), ['fecha_emision']),
                'Actualización de orden de compra'
            );
        });

        return redirect()
            ->route('compras.show', $compra)
            ->with('status', 'Orden de compra actualizada correctamente.');
    }

    public function enviar(Request $request, OrdenCompra $compra): RedirectResponse
    {
        DB::transaction(function () use ($request, $compra): void {
            $compra = OrdenCompra::query()->lockForUpdate()->findOrFail($compra->id_orden_compra);

            if ($compra->estado !== 'PENDIENTE') {
                throw ValidationException::withMessages([
                    'estado' => 'Solo se pueden enviar órdenes pendientes.',
                ]);
            }

            $anteriores = Arr::except($compra->getAttributes(), ['fecha_emision']);
            $compra->forceFill(['estado' => 'ENVIADA'])->save();

            $this->registrarAuditoria(
                $request,
                'orden_compra',
                'ENVIAR',
                $compra->id_orden_compra,
                $anteriores,
                Arr::except($compra->getAttributes(), ['fecha_emision']),
                'Envío de orden de compra al proveedor'
            );
        });

        return redirect()
            ->route('compras.show', $compra)
            ->with('status', 'Orden marcada como enviada.');
    }

    public function anular(Request $request, OrdenCompra $compra): RedirectResponse
    {
        $data = $request->validate([
            'motivo_anulacion' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request, $compra): void {
            $compra = OrdenCompra::query()->with('detalles')->lockForUpdate()->findOrFail($compra->id_orden_compra);

            if (! in_array($compra->estado, ['PENDIENTE', 'ENVIADA'], true)) {
                throw ValidationException::withMessages([
                    'motivo_anulacion' => 'Solo se pueden anular órdenes pendientes o enviadas.',
                ]);
            }

            if ($compra->detalles->contains(fn ($detalle) => (float) $detalle->cantidad_recibida > 0)) {
                throw ValidationException::withMessages([
                    'motivo_anulacion' => 'La orden ya tiene mercadería recibida y no puede anularse.',
                ]);
            }

            $anteriores = Arr::except($compra->getAttributes(), ['fecha_emision']);

            $compra->forceFill([
                'estado' => 'ANULADA',
                'motivo_anulacion' => $data['motivo_anulacion'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'orden_compra',
                'ANULAR',
                $compra->id_orden_compra,
                $anteriores,
                Arr::except($compra->getAttributes(), ['fecha_emision']),
                'Anulación de orden de compra'
            );
        });

        return redirect()
            ->route('compras.show', $compra)
            ->with('status', 'Orden de compra anulada correctamente.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'id_proveedor' => ['required', 'integer', 'exists:proveedor,id_proveedor'],
            'fecha_estimada' => ['nullable', 'date'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_producto' => ['required', 'integer', 'distinct', 'exists:producto,id_producto'],
            'detalles.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:9999999999.999'],
            'detalles.*.precio_unitario' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);
    }

    private function proveedorActivo(int $idProveedor): Proveedor
    {
        $proveedor = Proveedor::query()->whereKey($idProveedor)->where('activo', true)->first();

        if (! $proveedor) {
            throw ValidationException::withMessages([
                'id_proveedor' => 'Debe seleccionar un proveedor activo.',
            ]);
        }

        return $proveedor;
    }

    private function lineasValidadas(array $detalles): array
    {
        $productos = Producto::query()
            ->whereIn('id_producto', collect($detalles)->pluck('id_producto')->map(fn ($id) => (int) $id)->all())
            ->get()
            ->keyBy('id_producto');

        $lineas = [];

        foreach ($detalles as $detalle) {
            $producto = $productos->get((int) $detalle['id_producto']);

            if (! $producto || ! $producto->activo) {
                throw ValidationException::withMessages([
                    'detalles' => 'Uno de los productos seleccionados no existe o está inactivo.',
                ]);
            }

            $cantidad = round((float) $detalle['cantidad'], 3);
            $precio = round((float) $detalle['precio_unitario'], 2);

            $lineas[] = [
                'id_producto' => $producto->id_producto,
                'cantidad' => $cantidad,
                'precio_unitario' => $precio,
                'importe' => round($cantidad * $precio, 2),
            ];
        }

        return $lineas;
    }

    private function catalogos(): array
    {
        return [
            'proveedores' => Proveedor::query()->where('activo', true)->orderBy('nombre')->get(),
            'productos' => Producto::query()
                ->with('unidadMedida')
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(),
        ];
    }

    private function generarNumero(): string
    {
        $prefijo = 'OC-'.now()->format('Ymd').'-';
        $ultimo = OrdenCompra::query()
            ->where('numero', 'like', $prefijo.'%')
            ->lockForUpdate()
            ->orderByDesc('id_orden_compra')
            ->value('numero');

        $secuencia = $ultimo ? ((int) substr($ultimo, -4)) + 1 : 1;

        return $prefijo.str_pad((string) $secuencia, 4, '0', STR_PAD_LEFT);
    }
}
