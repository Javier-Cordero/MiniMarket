<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\MedioPago;
use App\Models\PagoVenta;
use App\Models\Producto;
use App\Models\TurnoCaja;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VentaController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $estado = (string) $request->input('estado', '');
        $desde = trim((string) $request->input('desde', ''));
        $hasta = trim((string) $request->input('hasta', ''));

        $ventas = Venta::query()
            ->with(['cliente', 'usuario'])
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('numero_comprobante', 'like', "%{$busqueda}%")
                        ->orWhereHas('cliente', function ($query) use ($busqueda): void {
                            $query->where('nombre', 'like', "%{$busqueda}%")
                                ->orWhere('documento', 'like', "%{$busqueda}%");
                        });
                });
            })
            ->when($estado !== '', fn ($query) => $query->where('estado', $estado))
            ->when($desde !== '', fn ($query) => $query->whereDate('fecha_hora', '>=', $desde))
            ->when($hasta !== '', fn ($query) => $query->whereDate('fecha_hora', '<=', $hasta))
            ->latest('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        return view('ventas.index', compact('ventas', 'busqueda', 'estado', 'desde', 'hasta'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $turno = $this->turnoAbierto($request);

        if (! $turno) {
            return redirect()
                ->route('caja.index')
                ->with('error', 'Debe abrir una caja para registrar ventas.');
        }

        $busqueda = trim((string) $request->input('q', ''));

        $productos = Producto::query()
            ->with('unidadMedida')
            ->where('activo', true)
            ->where('stock_estante', '>', 0)
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('codigo_barras', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', [
            'turno' => $turno,
            'productos' => $productos,
            'clientes' => Cliente::query()->where('activo', true)->orderBy('nombre')->get(),
            'mediosPago' => MedioPago::query()->where('activo', true)->orderBy('nombre')->get(),
            'busqueda' => $busqueda,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_cliente' => ['nullable', 'integer', 'exists:cliente,id_cliente'],
            'id_medio_pago' => ['required', 'integer', 'exists:medio_pago,id_medio_pago'],
            'monto_recibido' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'referencia' => ['nullable', 'string', 'max:100'],
            'descuento' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id_producto' => ['required', 'integer', 'distinct', 'exists:producto,id_producto'],
            'productos.*.cantidad' => ['required', 'numeric', 'gt:0', 'max:9999999999.999'],
        ]);

        $resultado = DB::transaction(function () use ($data, $request): array {
            $usuario = $request->user();

            $turno = TurnoCaja::query()
                ->where('id_usuario', $usuario->id_usuario)
                ->where('estado', 'ABIERTA')
                ->lockForUpdate()
                ->latest('id_turno')
                ->first();

            if (! $turno) {
                throw ValidationException::withMessages([
                    'productos' => 'No existe una caja abierta para este usuario.',
                ]);
            }

            $idsProductos = collect($data['productos'])->pluck('id_producto')->map(fn ($id) => (int) $id)->all();
            $productos = Producto::query()
                ->whereIn('id_producto', $idsProductos)
                ->lockForUpdate()
                ->get()
                ->keyBy('id_producto');

            $lineas = [];
            $subtotal = 0.0;

            foreach ($data['productos'] as $linea) {
                $producto = $productos->get((int) $linea['id_producto']);

                if (! $producto || ! $producto->activo) {
                    throw ValidationException::withMessages([
                        'productos' => 'Uno de los productos seleccionados no existe o está inactivo.',
                    ]);
                }

                $cantidad = round((float) $linea['cantidad'], 3);
                $stock = round((float) $producto->stock_estante, 3);

                if ($cantidad <= 0) {
                    throw ValidationException::withMessages([
                        'productos' => 'La cantidad vendida debe ser mayor a cero.',
                    ]);
                }

                if ($cantidad > $stock + 0.0005) {
                    throw ValidationException::withMessages([
                        'productos' => 'Stock insuficiente en estante para '.$producto->nombre.'. Disponible: '.number_format($stock, 3).'.',
                    ]);
                }

                $precio = round((float) $producto->precio_venta, 2);
                $importe = round($cantidad * $precio, 2);
                $subtotal = round($subtotal + $importe, 2);

                $lineas[] = [
                    'id_producto' => $producto->id_producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                ];
            }

            $descuento = round((float) ($data['descuento'] ?? 0), 2);

            if ($descuento > $subtotal + 0.0005) {
                throw ValidationException::withMessages([
                    'descuento' => 'El descuento no puede superar el subtotal de la venta.',
                ]);
            }

            $total = round($subtotal - $descuento, 2);

            if ($total <= 0) {
                throw ValidationException::withMessages([
                    'descuento' => 'El total de la venta debe ser mayor a cero.',
                ]);
            }

            $medio = MedioPago::query()->where('id_medio_pago', $data['id_medio_pago'])->where('activo', true)->first();

            if (! $medio) {
                throw ValidationException::withMessages([
                    'id_medio_pago' => 'El medio de pago seleccionado no está activo.',
                ]);
            }

            $recibido = round((float) $data['monto_recibido'], 2);

            if ($recibido + 0.0005 < $total) {
                throw ValidationException::withMessages([
                    'monto_recibido' => 'El importe recibido es menor al total de la venta.',
                ]);
            }

            $referencia = trim((string) ($data['referencia'] ?? ''));

            if ($medio->requiere_referencia && $referencia === '') {
                throw ValidationException::withMessages([
                    'referencia' => 'Debe registrar la referencia del pago para este medio.',
                ]);
            }

            $esQr = strtoupper($medio->codigo) === 'QR';
            $cambio = strtoupper($medio->codigo) === 'EFECTIVO' ? round($recibido - $total, 2) : 0.0;

            $venta = Venta::create([
                'id_turno' => $turno->id_turno,
                'id_usuario' => $usuario->id_usuario,
                'id_cliente' => $data['id_cliente'] ?? null,
                'numero_comprobante' => $this->generarNumeroComprobante(),
                'fecha_hora' => now(),
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'estado' => 'PENDIENTE',
                'tipo_confirmacion' => null,
                'observacion' => $data['observacion'] ?? null,
            ]);

            foreach ($lineas as $linea) {
                DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $linea['id_producto'],
                    'id_lote' => null,
                    'cantidad' => $linea['cantidad'],
                    'precio_unitario' => $linea['precio_unitario'],
                    'descuento' => 0,
                ]);
            }

            PagoVenta::create([
                'id_venta' => $venta->id_venta,
                'id_medio_pago' => $medio->id_medio_pago,
                'monto' => $total,
                'referencia' => $referencia === '' ? null : $referencia,
                'estado' => $esQr ? 'PENDIENTE' : 'CONFIRMADO',
                'fecha_hora' => now(),
            ]);

            if (! $esQr) {
                $venta->forceFill([
                    'estado' => 'CONFIRMADA',
                    'tipo_confirmacion' => 'MANUAL',
                ])->save();
            }

            $this->registrarAuditoria(
                $request,
                'venta',
                'CREAR',
                $venta->id_venta,
                null,
                Arr::except($venta->getAttributes(), ['fecha_hora']),
                $esQr ? 'Registro de venta pendiente de QR' : 'Registro y confirmación de venta'
            );

            return [
                'venta' => $venta,
                'cambio' => $cambio,
                'pendienteQr' => $esQr,
            ];
        });

        return redirect()
            ->route('ventas.show', $resultado['venta'])
            ->with('status', $resultado['pendienteQr']
                ? 'Venta registrada. El pago QR queda pendiente de confirmación.'
                : 'Venta confirmada y comprobante generado.')
            ->with('cambio', $resultado['cambio']);
    }

    public function show(Venta $venta): View
    {
        $venta->load([
            'cliente',
            'usuario',
            'turno.caja',
            'detalles.producto.unidadMedida',
            'pagos.medioPago',
        ]);

        $tienePagoQrPendiente = $venta->pagos
            ->contains(fn ($pago) => $pago->estado === 'PENDIENTE' && strtoupper($pago->medioPago?->codigo ?? '') === 'QR');

        return view('ventas.show', compact('venta', 'tienePagoQrPendiente'));
    }

    public function confirmarPago(Request $request, Venta $venta): RedirectResponse
    {
        DB::transaction(function () use ($request, $venta): void {
            $venta = Venta::query()->with('detalles')->lockForUpdate()->findOrFail($venta->id_venta);

            if ($venta->estado !== 'PENDIENTE') {
                throw ValidationException::withMessages([
                    'venta' => 'Solo se pueden confirmar ventas pendientes.',
                ]);
            }

            $pago = PagoVenta::query()
                ->with('medioPago')
                ->where('id_venta', $venta->id_venta)
                ->where('estado', 'PENDIENTE')
                ->lockForUpdate()
                ->first();

            if (! $pago || strtoupper($pago->medioPago?->codigo ?? '') !== 'QR') {
                throw ValidationException::withMessages([
                    'venta' => 'La venta no tiene un pago QR pendiente para confirmar.',
                ]);
            }

            foreach ($venta->detalles as $detalle) {
                $producto = Producto::query()->lockForUpdate()->findOrFail($detalle->id_producto);
                $stock = round((float) $producto->stock_estante, 3);
                $cantidad = round((float) $detalle->cantidad, 3);

                if ($cantidad > $stock + 0.0005) {
                    throw ValidationException::withMessages([
                        'venta' => 'Stock insuficiente para confirmar la venta de '.$producto->nombre.'. Disponible: '.number_format($stock, 3).'.',
                    ]);
                }
            }

            $anteriores = Arr::except($venta->getAttributes(), ['fecha_hora']);

            $pago->forceFill(['estado' => 'CONFIRMADO'])->save();

            $venta->forceFill([
                'estado' => 'CONFIRMADA',
                'tipo_confirmacion' => 'MANUAL',
            ])->save();

            $this->registrarAuditoria(
                $request,
                'venta',
                'CONFIRMAR_PAGO',
                $venta->id_venta,
                $anteriores,
                Arr::except($venta->getAttributes(), ['fecha_hora']),
                'Confirmación manual de pago QR'
            );
        });

        return redirect()
            ->route('ventas.show', $venta)
            ->with('status', 'Pago QR confirmado y venta registrada definitivamente.');
    }

    public function cancelar(Request $request, Venta $venta): RedirectResponse
    {
        $data = $request->validate([
            'motivo_cancelacion' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request, $venta): void {
            $venta = Venta::query()->lockForUpdate()->findOrFail($venta->id_venta);
            $usuario = $request->user();

            if ($venta->estado !== 'PENDIENTE') {
                throw ValidationException::withMessages([
                    'motivo_cancelacion' => 'Solo se pueden cancelar ventas pendientes. Si la venta ya fue confirmada, debe registrar una devolución.',
                ]);
            }

            if ($usuario->rol?->nombre === 'CAJERO' && $venta->id_usuario !== $usuario->id_usuario) {
                abort(403);
            }

            $anteriores = Arr::except($venta->getAttributes(), ['fecha_hora']);

            $venta->forceFill([
                'estado' => 'CANCELADA',
                'motivo_cancelacion' => $data['motivo_cancelacion'],
            ])->save();

            PagoVenta::query()
                ->where('id_venta', $venta->id_venta)
                ->where('estado', 'PENDIENTE')
                ->update(['estado' => 'ANULADO']);

            $this->registrarAuditoria(
                $request,
                'venta',
                'CANCELAR',
                $venta->id_venta,
                $anteriores,
                Arr::except($venta->getAttributes(), ['fecha_hora']),
                'Cancelación de venta pendiente'
            );
        });

        return redirect()
            ->route('ventas.show', $venta)
            ->with('status', 'Venta cancelada sin afectar el inventario.');
    }

    private function turnoAbierto(Request $request): ?TurnoCaja
    {
        return TurnoCaja::query()
            ->with('caja')
            ->where('id_usuario', $request->user()->id_usuario)
            ->where('estado', 'ABIERTA')
            ->latest('id_turno')
            ->first();
    }

    private function generarNumeroComprobante(): string
    {
        $prefijo = 'VEN-'.now()->format('Ymd').'-';
        $ultimo = Venta::query()
            ->where('numero_comprobante', 'like', $prefijo.'%')
            ->lockForUpdate()
            ->orderByDesc('id_venta')
            ->value('numero_comprobante');

        $secuencia = $ultimo ? ((int) substr($ultimo, -4)) + 1 : 1;

        return $prefijo.str_pad((string) $secuencia, 4, '0', STR_PAD_LEFT);
    }
}
