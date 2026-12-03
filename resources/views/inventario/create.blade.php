@extends('layouts.app')

@section('title', 'Registrar movimiento de inventario')

@section('content')
    @php($tipo = old('tipo', 'ENTRADA'))
    @php($ubicacion = old('ubicacion', 'ALMACEN'))

    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Registrar movimiento</h1>
                <p class="muted">{{ $producto->nombre }} · {{ $producto->codigo }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('inventario.show', $producto) }}">Volver al inventario</a>
        </div>

        <div class="stat-grid">
            <div class="stat">
                <span>Stock almacén</span>
                <strong>{{ number_format((float) $producto->stock_almacen, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Stock estante</span>
                <strong>{{ number_format((float) $producto->stock_estante, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Stock total</span>
                <strong>{{ number_format($producto->stock_total, 3) }}</strong>
            </div>
        </div>

        <div class="note">
            Las entradas y salidas suman o restan cantidad. El ajuste reemplaza el stock de la ubicación
            seleccionada por la cantidad contada físicamente.
        </div>

        <form method="POST" action="{{ route('inventario.store', $producto) }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="tipo">Tipo de movimiento</label>
                    <select id="tipo" name="tipo" required>
                        <option value="ENTRADA" @selected($tipo === 'ENTRADA')>Entrada</option>
                        <option value="SALIDA" @selected($tipo === 'SALIDA')>Salida</option>
                        <option value="AJUSTE" @selected($tipo === 'AJUSTE')>Ajuste por conteo físico</option>
                    </select>
                </div>

                <div class="field">
                    <label for="ubicacion">Ubicación</label>
                    <select id="ubicacion" name="ubicacion" required>
                        <option value="ALMACEN" @selected($ubicacion === 'ALMACEN')>Almacén</option>
                        <option value="ESTANTE" @selected($ubicacion === 'ESTANTE')>Estante</option>
                    </select>
                </div>

                <div class="field" id="cantidad-field">
                    <label for="cantidad">Cantidad</label>
                    <input id="cantidad" name="cantidad" type="number" value="{{ old('cantidad') }}" min="0.001" max="9999999999.999" step="0.001">
                </div>

                <div class="field" id="stock-contado-field">
                    <label for="stock_contado">Cantidad contada</label>
                    <input id="stock_contado" name="stock_contado" type="number" value="{{ old('stock_contado') }}" min="0" max="9999999999.999" step="0.001">
                </div>

                <div class="field full">
                    <label for="motivo">Motivo</label>
                    <textarea id="motivo" name="motivo" required maxlength="255">{{ old('motivo') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Registrar movimiento</button>
                <a class="btn btn-secondary" href="{{ route('inventario.show', $producto) }}">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        const tipoMovimiento = document.getElementById('tipo');
        const campoCantidad = document.getElementById('cantidad-field');
        const campoContado = document.getElementById('stock-contado-field');

        function actualizarCamposMovimiento() {
            const esAjuste = tipoMovimiento.value === 'AJUSTE';
            campoCantidad.style.display = esAjuste ? 'none' : '';
            campoContado.style.display = esAjuste ? '' : 'none';
        }

        tipoMovimiento.addEventListener('change', actualizarCamposMovimiento);
        actualizarCamposMovimiento();
    </script>
@endsection
