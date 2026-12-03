<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\DetalleOrdenCompra;
use App\Models\DetalleRecepcion;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Recepcion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RecepcionController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');
        $proveedorId = (int) $request->input('id_proveedor', 0);

        $recepciones = Recepcion::query()
            ->with(['proveedor', 'ordenCompra', 'usuario'])
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('numero', 'like', "%{$busqueda}%")
                        ->orWhereHas('proveedor', function ($query) use ($busqueda): void {
                            $query->where('nombre', 'like', "%{$busqueda}%")
                                ->orWhere('documento', 'like', "%{$busqueda}%");
                        })
                        ->orWhereHas('ordenCompra', function ($query) use ($busqueda): void {
                            $query->where('numero', 'like', "%{$busqueda}%");
                        });
                });
            })
            ->when($estado !== '', fn ($query) => $query->where('estado', $estado))
            ->when($proveedorId > 0, fn ($query) => $query->where('id_proveedor', $proveedorId))
            ->latest('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        return view('recepciones.index', [
            'recepciones' => $recepciones,
            'busqueda' => $busqueda,
            'estado' => $estado,
            'proveedorId' => $proveedorId,
            'proveedores' => Proveedor::query()->orderBy('nombre')->get(),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $ordenId = (int) $request->input('orden', 0);
        $ordenSeleccionada = null;

        if ($ordenId > 0) {
            $ordenSeleccionada = OrdenCompra::query()
                ->with(['proveedor', 'detalles.producto.unidadMedida'])
                ->whereIn('estado', ['ENVIADA', 'PARCIAL'])
                ->find($ordenId);

            if (! $ordenSeleccionada) {
                return redirect()
                    ->route('recepciones.create')
                    ->with('error', 'La orden seleccionada no existe o ya no está disponible para recepción.');
            }
        }

        $ordenes = OrdenCompra::query()
            ->with('proveedor')
            ->whereIn('estado', ['ENVIADA', 'PARCIAL'])
            ->latest('fecha_emision')
            ->get();

        return view('recepciones.create', [
            'ordenSeleccionada' => $ordenSeleccionada,
            'ordenes' => $ordenes,
            'proveedores' => Proveedor::query()->where('activo', true)->orderBy('nombre')->get(),
            'productos' => Producto::query()
                ->with('unidadMedida')
                ->where('activo', true)
                ->orderBy('nombre')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_orden_compra' => ['nullable', 'integer', 'exists:orden_compra,id_orden_compra'],
            'id_proveedor' => ['required', 'integer', 'exists:proveedor,id_proveedor'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.id_producto' => ['required', 'integer', 'distinct', 'exists:producto,id_producto'],
            'detalles.*.cantidad_recibida' => ['required', 'numeric', 'min:0', 'max:9999999999.999'],
            'detalles.*.precio_unitario' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'detalles.*.numero_lote' => ['nullable', 'string', 'max:50'],
            'detalles.*.fecha_vencimiento' => ['nullable', 'date'],
        ]);

        $recepcion = DB::transaction(function () use ($data, $request): Recepcion {
            $orden = null;
            $detallesOrden = collect();

            if (! empty($data['id_orden_compra'])) {
                $orden = OrdenCompra::query()
                    ->with('detalles')
                    ->lockForUpdate()
                    ->findOrFail($data['id_orden_compra']);

                if (! in_array($orden->estado, ['ENVIADA', 'PARCIAL'], true)) {
                    throw ValidationException::withMessages([
                        'id_orden_compra' => 'La orden seleccionada no está disponible para recepción.',
                    ]);
                }

                if ((int) $orden->id_proveedor !== (int) $data['id_proveedor']) {
                    throw ValidationException::withMessages([
                        'id_proveedor' => 'El proveedor no coincide con el proveedor de la orden.',
                    ]);
                }

                $proveedor = Proveedor::query()->findOrFail($orden->id_proveedor);
                $detallesOrden = $orden->detalles->keyBy('id_producto');
            } else {
                $proveedor = Proveedor::query()->whereKey($data['id_proveedor'])->where('activo', true)->first();

                if (! $proveedor) {
                    throw ValidationException::withMessages([
                        'id_proveedor' => 'Debe seleccionar un proveedor activo.',
                    ]);
                }
            }

            $idsProductos = collect($data['detalles'])->pluck('id_producto')->map(fn ($id) => (int) $id)->all();
            $productos = Producto::query()
                ->whereIn('id_producto', $idsProductos)
                ->get()
                ->keyBy('id_producto');

            $lineas = [];
            $total = 0.0;

            foreach ($data['detalles'] as $indice => $detalle) {
                $cantidad = round((float) $detalle['cantidad_recibida'], 3);

                if ($cantidad <= 0) {
                    continue;
                }

                $producto = $productos->get((int) $detalle['id_producto']);

                if (! $producto) {
                    throw ValidationException::withMessages([
                        "detalles.{$indice}.id_producto" => 'El producto seleccionado no existe.',
                    ]);
                }

                if (! $orden && ! $producto->activo) {
                    throw ValidationException::withMessages([
                        "detalles.{$indice}.id_producto" => 'El producto seleccionado está inactivo.',
                    ]);
                }

                if ($orden) {
                    $detalleOrden = $detallesOrden->get((int) $detalle['id_producto']);

                    if (! $detalleOrden) {
                        throw ValidationException::withMessages([
                            "detalles.{$indice}.id_producto" => 'El producto no pertenece a la orden seleccionada.',
                        ]);
                    }

                    $pendiente = round((float) $detalleOrden->cantidad - (float) $detalleOrden->cantidad_recibida, 3);

                    if ($cantidad > $pendiente + 0.0005) {
                        throw ValidationException::withMessages([
                            "detalles.{$indice}.cantidad_recibida" => 'La cantidad recibida supera lo pendiente ('.number_format($pendiente, 3).').',
                        ]);
                    }
                }

                $numeroLote = trim((string) ($detalle['numero_lote'] ?? ''));
                $fechaVencimiento = $detalle['fecha_vencimiento'] ?? null;

                if ($producto->perecedero && ($numeroLote === '' || $fechaVencimiento === null)) {
                    throw ValidationException::withMessages([
                        "detalles.{$indice}.numero_lote" => 'Debe registrar lote y fecha de vencimiento para el producto perecedero '.$producto->nombre.'.',
                    ]);
                }

                $precio = round((float) $detalle['precio_unitario'], 2);
                $importe = round($cantidad * $precio, 2);
                $total = round($total + $importe, 2);

                $lineas[] = [
                    'id_producto' => $producto->id_producto,
                    'cantidad_recibida' => $cantidad,
                    'precio_unitario' => $precio,
                    'numero_lote' => $numeroLote === '' ? null : $numeroLote,
                    'fecha_vencimiento' => $fechaVencimiento,
                ];
            }

            if ($lineas === []) {
                throw ValidationException::withMessages([
                    'detalles' => 'Debe registrar al menos un producto con cantidad recibida mayor a cero.',
                ]);
            }

            $recepcion = Recepcion::create([
                'id_orden_compra' => $orden?->id_orden_compra,
                'id_proveedor' => $proveedor->id_proveedor,
                'id_usuario' => $request->user()->id_usuario,
                'numero' => $this->generarNumero(),
                'fecha_hora' => now(),
                'estado' => 'COMPLETA',
                'total' => $total,
                'observacion' => $data['observacion'] ?? null,
            ]);

            foreach ($lineas as $linea) {
                DetalleRecepcion::create([
                    'id_recepcion' => $recepcion->id_recepcion,
                    'id_producto' => $linea['id_producto'],
                    'cantidad_recibida' => $linea['cantidad_recibida'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'numero_lote' => $linea['numero_lote'],
                    'fecha_vencimiento' => $linea['fecha_vencimiento'],
                ]);
            }

            if ($orden) {
                $pendientes = DetalleOrdenCompra::query()
                    ->where('id_orden_compra', $orden->id_orden_compra)
                    ->whereRaw('cantidad_recibida + 0.0005 < cantidad')
                    ->count();

                $estadoOrden = $pendientes === 0 ? 'RECIBIDA' : 'PARCIAL';
                $orden->forceFill(['estado' => $estadoOrden])->save();

                $recepcion->forceFill([
                    'estado' => $estadoOrden === 'RECIBIDA' ? 'COMPLETA' : 'PARCIAL',
                ])->save();
            }

            $this->registrarAuditoria(
                $request,
                'recepcion',
                'CREAR',
                $recepcion->id_recepcion,
                null,
                Arr::except($recepcion->getAttributes(), ['fecha_hora']),
                'Recepción de mercadería'
            );

            return $recepcion;
        });

        return redirect()
            ->route('recepciones.show', $recepcion)
            ->with('status', 'Recepción registrada. El stock y los lotes fueron actualizados.');
    }

    public function show(Recepcion $recepcion): View
    {
        $recepcion->load([
            'proveedor',
            'ordenCompra',
            'usuario',
            'detalles.producto.unidadMedida',
            'lotes.producto',
        ]);

        return view('recepciones.show', compact('recepcion'));
    }

    private function generarNumero(): string
    {
        $prefijo = 'REC-'.now()->format('Ymd').'-';
        $ultimo = Recepcion::query()
            ->where('numero', 'like', $prefijo.'%')
            ->lockForUpdate()
            ->orderByDesc('id_recepcion')
            ->value('numero');

        $secuencia = $ultimo ? ((int) substr($ultimo, -4)) + 1 : 1;

        return $prefijo.str_pad((string) $secuencia, 4, '0', STR_PAD_LEFT);
    }
}
