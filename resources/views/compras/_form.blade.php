@php($compra = $compra ?? null)
@php($detallesIniciales = old('detalles', $compra?->detalles?->map(fn ($detalle) => [
    'id_producto' => $detalle->id_producto,
    'cantidad' => $detalle->cantidad,
    'precio_unitario' => $detalle->precio_unitario,
])->all() ?? [['id_producto' => '', 'cantidad' => '1', 'precio_unitario' => '0.00']]))
@php($lineas = array_values($detallesIniciales))

<div class="form-grid">
    <div class="field">
        <label for="id_proveedor">Proveedor</label>
        <select id="id_proveedor" name="id_proveedor" required>
            <option value="">Seleccione un proveedor</option>
            @foreach ($proveedores as $proveedor)
                <option value="{{ $proveedor->id_proveedor }}" @selected((string) old('id_proveedor', $compra?->id_proveedor) === (string) $proveedor->id_proveedor)>
                    {{ $proveedor->nombre }} · {{ $proveedor->documento }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="fecha_estimada">Fecha estimada de entrega</label>
        <input id="fecha_estimada" name="fecha_estimada" type="date" value="{{ old('fecha_estimada', $compra?->fecha_estimada?->format('Y-m-d')) }}">
    </div>

    <div class="field full">
        <label for="observacion">Observación</label>
        <textarea id="observacion" name="observacion" maxlength="255">{{ old('observacion', $compra?->observacion) }}</textarea>
    </div>
</div>

<h2>Productos de la orden</h2>

<div class="table-wrap">
    <table class="line-table">
        <thead>
            <tr>
                <th class="product-cell">Producto</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="lineas-compra">
            @foreach ($lineas as $indice => $linea)
                <tr class="linea">
                    <td class="product-cell">
                        <select name="detalles[{{ $indice }}][id_producto]" required>
                            <option value="">Seleccione un producto</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_compra }}" @selected((string) old("detalles.{$indice}.id_producto", $linea['id_producto'] ?? '') === (string) $producto->id_producto)>
                                    {{ $producto->nombre }} · {{ $producto->codigo }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input name="detalles[{{ $indice }}][cantidad]" type="number" value="{{ old("detalles.{$indice}.cantidad", $linea['cantidad'] ?? '1') }}" required min="0.001" max="9999999999.999" step="0.001" class="cantidad">
                    </td>
                    <td>
                        <input name="detalles[{{ $indice }}][precio_unitario]" type="number" value="{{ old("detalles.{$indice}.precio_unitario", $linea['precio_unitario'] ?? '0.00') }}" required min="0" max="9999999999.99" step="0.01" class="precio">
                    </td>
                    <td class="subtotal">{{ number_format((float) old("detalles.{$indice}.cantidad", $linea['cantidad'] ?? 0) * (float) old("detalles.{$indice}.precio_unitario", $linea['precio_unitario'] ?? 0), 2) }}</td>
                    <td>
                        <button class="btn btn-danger btn-small quitar-linea" type="button">Quitar</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="form-actions">
    <button class="btn btn-secondary" id="agregar-linea" type="button">Agregar producto</button>
</div>

<div class="summary-box">
    <div class="summary-row total">
        <span>Total</span>
        <span id="total-compra">0.00</span>
    </div>
</div>

<div class="form-actions">
    <button class="btn" type="submit">{{ $compra ? 'Actualizar orden' : 'Crear orden' }}</button>
    <a class="btn btn-secondary" href="{{ $compra ? route('compras.show', $compra) : route('compras.index') }}">Cancelar</a>
</div>

<template id="linea-plantilla">
    <tr class="linea">
        <td class="product-cell">
            <select name="detalles[__INDEX__][id_producto]" required>
                <option value="">Seleccione un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_compra }}">
                        {{ $producto->nombre }} · {{ $producto->codigo }}
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input name="detalles[__INDEX__][cantidad]" type="number" value="1" required min="0.001" max="9999999999.999" step="0.001" class="cantidad">
        </td>
        <td>
            <input name="detalles[__INDEX__][precio_unitario]" type="number" value="0.00" required min="0" max="9999999999.99" step="0.01" class="precio">
        </td>
        <td class="subtotal">0.00</td>
        <td>
            <button class="btn btn-danger btn-small quitar-linea" type="button">Quitar</button>
        </td>
    </tr>
</template>

<script>
    const contenedorLineas = document.getElementById('lineas-compra');
    const plantillaLinea = document.getElementById('linea-plantilla');
    let siguienteIndice = {{ count($lineas) }};

    function recalcularTotales() {
        let total = 0;

        contenedorLineas.querySelectorAll('.linea').forEach(function (fila) {
            const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
            const precio = parseFloat(fila.querySelector('.precio').value) || 0;
            const subtotal = cantidad * precio;
            fila.querySelector('.subtotal').textContent = subtotal.toFixed(2);
            total += subtotal;
        });

        document.getElementById('total-compra').textContent = total.toFixed(2);
    }

    function prepararFila(fila) {
        fila.querySelectorAll('.cantidad, .precio').forEach(function (campo) {
            campo.addEventListener('input', recalcularTotales);
        });

        fila.querySelector('.quitar-linea').addEventListener('click', function () {
            if (contenedorLineas.querySelectorAll('.linea').length > 1) {
                fila.remove();
            } else {
                fila.querySelectorAll('select, input').forEach(function (campo) {
                    if (campo.tagName === 'SELECT') {
                        campo.value = '';
                    } else if (campo.classList.contains('cantidad')) {
                        campo.value = '1';
                    } else {
                        campo.value = '0.00';
                    }
                });
            }

            recalcularTotales();
        });

        const selectorProducto = fila.querySelector('select');

        selectorProducto.addEventListener('change', function () {
            const opcion = selectorProducto.options[selectorProducto.selectedIndex];
            const precio = opcion ? opcion.dataset.precio : null;
            const campoPrecio = fila.querySelector('.precio');

            if (precio !== null && parseFloat(campoPrecio.value) === 0) {
                campoPrecio.value = parseFloat(precio).toFixed(2);
            }

            recalcularTotales();
        });
    }

    document.getElementById('agregar-linea').addEventListener('click', function () {
        const html = plantillaLinea.innerHTML.replace(/__INDEX__/g, String(siguienteIndice));
        siguienteIndice += 1;
        contenedorLineas.insertAdjacentHTML('beforeend', html);
        prepararFila(contenedorLineas.lastElementChild);
        recalcularTotales();
    });

    contenedorLineas.querySelectorAll('.linea').forEach(prepararFila);
    recalcularTotales();
</script>
