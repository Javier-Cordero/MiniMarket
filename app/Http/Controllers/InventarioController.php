<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Categoria;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventarioController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $categoriaId = (int) $request->input('id_categoria', 0);
        $estado = (string) $request->input('estado', '');

        $productos = Producto::query()
            ->with(['categoria', 'unidadMedida'])
            ->where('activo', true)
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('codigo_barras', 'like', "%{$busqueda}%");
                });
            })
            ->when($categoriaId > 0, fn ($query) => $query->where('id_categoria', $categoriaId))
            ->when($estado === 'agotado', function ($query): void {
                $query->whereRaw('(stock_almacen + stock_estante) <= 0');
            })
            ->when($estado === 'bajo_minimo', function ($query): void {
                $query->whereRaw('(stock_almacen + stock_estante) > 0 AND (stock_almacen + stock_estante) <= stock_minimo');
            })
            ->when($estado === 'disponible', function ($query): void {
                $query->whereRaw('(stock_almacen + stock_estante) > stock_minimo');
            })
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('inventario.index', [
            'productos' => $productos,
            'busqueda' => $busqueda,
            'categoriaId' => $categoriaId,
            'estado' => $estado,
            'categorias' => Categoria::query()->where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function show(Producto $producto): View
    {
        $producto->load(['categoria', 'marca', 'unidadMedida']);

        $lotes = $producto->lotes()
            ->orderByRaw('fecha_vencimiento IS NULL')
            ->orderBy('fecha_vencimiento')
            ->get();

        $movimientos = $producto->movimientosInventario()
            ->with('usuario')
            ->latest('fecha_hora')
            ->paginate(15);

        return view('inventario.show', compact('producto', 'lotes', 'movimientos'));
    }

    public function create(Producto $producto): View
    {
        $producto->load(['categoria', 'unidadMedida']);

        return view('inventario.create', compact('producto'));
    }

    public function store(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data, $producto, $request): void {
            $producto = Producto::query()->lockForUpdate()->findOrFail($producto->id_producto);
            $columna = $data['ubicacion'] === 'ALMACEN' ? 'stock_almacen' : 'stock_estante';
            $stockAnterior = round((float) $producto->getAttribute($columna), 3);
            $stockNuevo = $stockAnterior;
            $cantidad = 0.0;

            if ($data['tipo'] === 'ENTRADA') {
                $cantidad = round((float) $data['cantidad'], 3);
                $stockNuevo = round($stockAnterior + $cantidad, 3);
            }

            if ($data['tipo'] === 'SALIDA') {
                $cantidad = round((float) $data['cantidad'], 3);

                if ($cantidad > $stockAnterior + 0.0001) {
                    throw ValidationException::withMessages([
                        'cantidad' => 'La salida no puede superar el stock disponible en '.$data['ubicacion'].'.',
                    ]);
                }

                $stockNuevo = round($stockAnterior - $cantidad, 3);
            }

            if ($data['tipo'] === 'AJUSTE') {
                $stockNuevo = round((float) $data['stock_contado'], 3);
                $diferencia = round($stockNuevo - $stockAnterior, 3);
                $cantidad = abs($diferencia);

                if ($cantidad < 0.0005) {
                    throw ValidationException::withMessages([
                        'stock_contado' => 'La cantidad contada coincide con el stock registrado; no hay ajuste que aplicar.',
                    ]);
                }
            }

            $producto->forceFill([$columna => $stockNuevo])->save();

            $movimiento = MovimientoInventario::create([
                'id_producto' => $producto->id_producto,
                'id_lote' => null,
                'id_usuario' => $request->user()?->id_usuario,
                'tipo' => $data['tipo'],
                'cantidad' => $cantidad,
                'ubicacion' => $data['ubicacion'],
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $data['motivo'],
                'referencia_tipo' => 'AJUSTE_MANUAL',
                'id_referencia' => null,
                'fecha_hora' => now(),
            ]);

            $this->registrarAuditoria(
                $request,
                'movimiento_inventario',
                'REGISTRAR',
                $movimiento->id_movimiento,
                null,
                $this->datosAuditoria($movimiento),
                'Movimiento manual de inventario'
            );
        });

        return redirect()
            ->route('inventario.show', $producto)
            ->with('status', 'Movimiento de inventario registrado correctamente.');
    }

    private function validatedData(Request $request): array
    {
        $reglas = [
            'tipo' => ['required', Rule::in(['ENTRADA', 'SALIDA', 'AJUSTE'])],
            'ubicacion' => ['required', Rule::in(['ALMACEN', 'ESTANTE'])],
            'motivo' => ['required', 'string', 'max:255'],
        ];

        if ($request->input('tipo') === 'AJUSTE') {
            $reglas['stock_contado'] = ['required', 'numeric', 'min:0', 'max:9999999999.999'];
        } else {
            $reglas['cantidad'] = ['required', 'numeric', 'gt:0', 'max:9999999999.999'];
        }

        return $request->validate($reglas);
    }

    private function datosAuditoria(MovimientoInventario $movimiento): array
    {
        return Arr::except($movimiento->getAttributes(), ['fecha_hora']);
    }
}
