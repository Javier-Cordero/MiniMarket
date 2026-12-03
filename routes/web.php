<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\TurnoCajaController;
use App\Http\Controllers\UnidadMedidaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('rol:PROPIETARIO,ADMINISTRADOR')->group(function (): void {
        Route::resource('usuarios', UsuarioController::class);

        Route::patch('usuarios/{usuario}/activar', [UsuarioController::class, 'activar'])
            ->name('usuarios.activar');

        Route::resource('productos', ProductoController::class);

        Route::patch('productos/{producto}/activar', [ProductoController::class, 'activar'])
            ->name('productos.activar');

        Route::resource('categorias', CategoriaController::class);

        Route::patch('categorias/{categoria}/activar', [CategoriaController::class, 'activar'])
            ->name('categorias.activar');

        Route::resource('marcas', MarcaController::class)->except(['show']);

        Route::patch('marcas/{marca}/activar', [MarcaController::class, 'activar'])
            ->name('marcas.activar');

        Route::resource('unidades', UnidadMedidaController::class)
            ->except(['show'])
            ->parameters(['unidades' => 'unidad']);

        Route::patch('unidades/{unidad}/activar', [UnidadMedidaController::class, 'activar'])
            ->name('unidades.activar');
    });

    Route::middleware('rol:PROPIETARIO,ADMINISTRADOR,ENCARGADO_ALMACEN')->group(function (): void {
        Route::get('inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('inventario/{producto}', [InventarioController::class, 'show'])->name('inventario.show');
        Route::get('inventario/{producto}/movimiento', [InventarioController::class, 'create'])
            ->name('inventario.create');
        Route::post('inventario/{producto}/movimiento', [InventarioController::class, 'store'])
            ->name('inventario.store');

        Route::resource('proveedores', ProveedorController::class)
            ->parameters(['proveedores' => 'proveedor']);

        Route::patch('proveedores/{proveedor}/activar', [ProveedorController::class, 'activar'])
            ->name('proveedores.activar');

        Route::resource('compras', OrdenCompraController::class)
            ->parameters(['compras' => 'compra']);

        Route::patch('compras/{compra}/enviar', [OrdenCompraController::class, 'enviar'])
            ->name('compras.enviar');

        Route::patch('compras/{compra}/anular', [OrdenCompraController::class, 'anular'])
            ->name('compras.anular');

        Route::resource('recepciones', RecepcionController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['recepciones' => 'recepcion']);
    });

    Route::middleware('rol:PROPIETARIO,ADMINISTRADOR,CAJERO')->group(function (): void {
        Route::resource('clientes', ClienteController::class);

        Route::patch('clientes/{cliente}/activar', [ClienteController::class, 'activar'])
            ->name('clientes.activar');

        Route::get('caja', [TurnoCajaController::class, 'index'])->name('caja.index');
        Route::post('caja/abrir', [TurnoCajaController::class, 'store'])->name('caja.store');
        Route::patch('caja/{turno}/cerrar', [TurnoCajaController::class, 'cerrar'])->name('caja.cerrar');

        Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);

        Route::patch('ventas/{venta}/confirmar-pago', [VentaController::class, 'confirmarPago'])
            ->name('ventas.confirmar-pago');

        Route::patch('ventas/{venta}/cancelar', [VentaController::class, 'cancelar'])
            ->name('ventas.cancelar');
    });
});
