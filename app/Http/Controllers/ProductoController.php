<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductoController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));
        $categoriaId = (int) $request->input('id_categoria', 0);
        $estado = (string) $request->input('estado', '');

        $productos = Producto::query()
            ->with(['categoria', 'marca', 'unidadMedida'])
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('codigo', 'like', "%{$busqueda}%")
                        ->orWhere('codigo_barras', 'like', "%{$busqueda}%")
                        ->orWhere('nombre', 'like', "%{$busqueda}%")
                        ->orWhereHas('categoria', function ($query) use ($busqueda): void {
                            $query->where('nombre', 'like', "%{$busqueda}%");
                        });
                });
            })
            ->when($categoriaId > 0, fn ($query) => $query->where('id_categoria', $categoriaId))
            ->when($estado === 'activo', fn ($query) => $query->where('activo', true))
            ->when($estado === 'inactivo', fn ($query) => $query->where('activo', false))
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('productos.index', [
            'productos' => $productos,
            'busqueda' => $busqueda,
            'categoriaId' => $categoriaId,
            'estado' => $estado,
            'categorias' => $this->categorias(),
        ]);
    }

    public function create(): View
    {
        return view('productos.create', $this->catalogos());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $producto = DB::transaction(function () use ($data, $request): Producto {
            $producto = Producto::create([
                'id_categoria' => $data['id_categoria'],
                'id_marca' => $data['id_marca'] ?? null,
                'id_unidad' => $data['id_unidad'],
                'codigo' => $data['codigo'],
                'codigo_barras' => $data['codigo_barras'] ?? null,
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'precio_compra' => $data['precio_compra'],
                'precio_venta' => $data['precio_venta'],
                'stock_almacen' => 0,
                'stock_estante' => 0,
                'stock_minimo' => $data['stock_minimo'],
                'dias_aviso_vencimiento' => $data['dias_aviso_vencimiento'],
                'perecedero' => (bool) $data['perecedero'],
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria(
                $request,
                'producto',
                'CREAR',
                $producto->id_producto,
                null,
                $this->datosAuditoria($producto),
                'Registro de producto'
            );

            return $producto;
        });

        return redirect()
            ->route('productos.show', $producto)
            ->with('status', 'Producto creado correctamente.');
    }

    public function show(Producto $producto): View
    {
        $producto->load([
            'categoria',
            'marca',
            'unidadMedida',
            'historialPrecios' => fn ($query) => $query->with('usuario')->latest('fecha_hora')->limit(20),
        ]);

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        return view('productos.edit', [
            'producto' => $producto,
            ...$this->catalogos($producto),
        ]);
    }

    public function update(Request $request, Producto $producto): RedirectResponse
    {
        $data = $this->validatedData($request, $producto);

        DB::transaction(function () use ($data, $producto, $request): void {
            $anteriores = $this->datosAuditoria($producto);
            $cambioPrecios = round((float) $producto->precio_compra, 2) !== round((float) $data['precio_compra'], 2)
                || round((float) $producto->precio_venta, 2) !== round((float) $data['precio_venta'], 2);

            if ($cambioPrecios && in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
                DB::statement('SET @usuario_actual = ?', [$request->user()?->id_usuario]);
            }

            $producto->fill([
                'id_categoria' => $data['id_categoria'],
                'id_marca' => $data['id_marca'] ?? null,
                'id_unidad' => $data['id_unidad'],
                'codigo' => $data['codigo'],
                'codigo_barras' => $data['codigo_barras'] ?? null,
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'precio_compra' => $data['precio_compra'],
                'precio_venta' => $data['precio_venta'],
                'stock_minimo' => $data['stock_minimo'],
                'dias_aviso_vencimiento' => $data['dias_aviso_vencimiento'],
                'perecedero' => (bool) $data['perecedero'],
                'activo' => (bool) $data['activo'],
            ])->save();

            $this->registrarAuditoria(
                $request,
                'producto',
                'ACTUALIZAR',
                $producto->id_producto,
                $anteriores,
                $this->datosAuditoria($producto),
                'Actualización de producto'
            );
        });

        return redirect()
            ->route('productos.show', $producto)
            ->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Request $request, Producto $producto): RedirectResponse
    {
        DB::transaction(function () use ($producto, $request): void {
            $anteriores = $this->datosAuditoria($producto);

            $producto->forceFill(['activo' => false])->save();

            $this->registrarAuditoria(
                $request,
                'producto',
                'DESACTIVAR',
                $producto->id_producto,
                $anteriores,
                $this->datosAuditoria($producto),
                'Desactivación de producto'
            );
        });

        return redirect()
            ->route('productos.index')
            ->with('status', 'Producto desactivado. Su historial se conserva.');
    }

    public function activar(Request $request, Producto $producto): RedirectResponse
    {
        DB::transaction(function () use ($producto, $request): void {
            $anteriores = $this->datosAuditoria($producto);

            $producto->forceFill(['activo' => true])->save();

            $this->registrarAuditoria(
                $request,
                'producto',
                'ACTIVAR',
                $producto->id_producto,
                $anteriores,
                $this->datosAuditoria($producto),
                'Reactivación de producto'
            );
        });

        return redirect()
            ->route('productos.show', $producto)
            ->with('status', 'Producto activado correctamente.');
    }

    private function validatedData(Request $request, ?Producto $producto = null): array
    {
        $codigoUnico = Rule::unique('producto', 'codigo');
        $barrasUnico = Rule::unique('producto', 'codigo_barras');

        if ($producto) {
            $codigoUnico->ignore($producto->id_producto, 'id_producto');
            $barrasUnico->ignore($producto->id_producto, 'id_producto');
        }

        return $request->validate([
            'id_categoria' => ['required', 'integer', 'exists:categoria,id_categoria'],
            'id_marca' => ['nullable', 'integer', 'exists:marca,id_marca'],
            'id_unidad' => ['required', 'integer', 'exists:unidad_medida,id_unidad'],
            'codigo' => ['required', 'string', 'max:50', $codigoUnico],
            'codigo_barras' => ['nullable', 'string', 'max:50', $barrasUnico],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio_compra' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'precio_venta' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock_minimo' => ['required', 'numeric', 'min:0', 'max:9999999999.999'],
            'dias_aviso_vencimiento' => ['required', 'integer', 'min:0', 'max:3650'],
            'perecedero' => ['required', 'boolean'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function categorias(): Collection
    {
        return Categoria::query()
            ->orderByDesc('activo')
            ->orderBy('nombre')
            ->get();
    }

    private function catalogos(?Producto $producto = null): array
    {
        return [
            'categorias' => $this->catalogo(Categoria::query(), 'id_categoria', 'activo', $producto?->id_categoria),
            'marcas' => $this->catalogo(Marca::query(), 'id_marca', 'activo', $producto?->id_marca),
            'unidades' => $this->catalogo(UnidadMedida::query(), 'id_unidad', 'activo', $producto?->id_unidad),
        ];
    }

    private function catalogo($query, string $llave, string $campoActivo, ?int $idActual): Collection
    {
        return $query
            ->where(function ($query) use ($campoActivo, $idActual, $llave): void {
                $query->where($campoActivo, true);

                if ($idActual !== null) {
                    $query->orWhere($llave, $idActual);
                }
            })
            ->orderBy('nombre')
            ->get();
    }

    private function datosAuditoria(Producto $producto): array
    {
        return Arr::except($producto->getAttributes(), [
            'creado_en',
            'actualizado_en',
        ]);
    }
}
