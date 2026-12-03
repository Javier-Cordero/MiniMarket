@extends('layouts.app')

@section('title', 'Nueva venta')

@section('content')
    @php($lineasIniciales = old('productos', [['id_producto' => '', 'cantidad' => '1']]))
    @php($lineas = array_values($lineasIniciales))

    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Punto de venta</h1>
                <p class="muted">Caja {{ $turno->caja?->nombre }} · Turno abierto {{ $turno->fecha_apertura?->format('d/m/Y H:i') }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('caja.index') }}">Ir a caja</a>
        </div>

        <form class="search" method="GET" action="{{ route('ventas.create') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar producto por código, código de barras o nombre">
            <button class="btn btn-secondary" type="submit">Buscar</button>
            @if ($busqueda !== '')
                <a href="{{ route('ventas.create') }}">Limpiar</a>
            @endif
        </form>

        <form method="POST" action="{{ route('ventas.store') }}">
            @csrf

            <div class="pos-layout">
                <div>
                    <h2>Productos</h2>

                    <div class="table-wrap">
                        <table class="line-table">
                            <thead>
                                <tr>
                                    <th class="product-cell">Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="lineas-venta">
                                @foreach ($lineas as $indice => $linea)
                                    <tr class="linea">
                                        <td class="product-cell">
                                            <select name="productos[{{ $indice }}][id_producto]" required class="producto">
                                                <option value="">Seleccione un producto</option>
                                                @foreach ($productos as $producto)
                                                    <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_venta }}" data-stock="{{ $producto->stock_estante }}" @selected((string) old("productos.{$indice}.id_producto", $linea['id_producto'] ?? '') === (string) $producto->id_producto)>
                                                        {{ $producto->nombre }} · {{ $producto->codigo }} · stock {{ number_format((float) $producto->stock_estante, 3) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="muted stock-info"></div>
                                        </td>
                                        <td>
                                            <input name="productos[{{ $indice }}][cantidad]" type="number" value="{{ old("productos.{$indice}.cantidad", $linea['cantidad'] ?? '1') }}" required min="0.001" max="9999999999.999" step="0.001" class="cantidad">
                                        </td>
                                        <td class="precio-linea">0.00</td>
                                        <td class="subtotal">0.00</td>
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

                    <div class="form-grid">
                        <div class="field">
                            <label for="id_cliente">Cliente</label>
                            <select id="id_cliente" name="id_cliente">
                                <option value="">Cliente ocasional</option>
                                @foreach ($clientes as $cliente)
                                    <option value="{{ $cliente->id_cliente }}" @selected((string) old('id_cliente') === (string) $cliente->id_cliente)>
                                        {{ $cliente->nombre }}{{ $cliente->documento ? ' · '.$cliente->documento : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field full">
                            <label for="observacion">Observación</label>
                            <textarea id="observacion" name="observacion" maxlength="255">{{ old('observacion') }}</textarea>
                        </div>
                    </div>
                </div>

                <div>
                    <h2>Cobro</h2>

                    <div class="summary-box">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="subtotal-venta">0.00</span>
                        </div>

                        <div class="field">
                            <label for="descuento">Descuento</label>
                            <input id="descuento" name="descuento" type="number" value="{{ old('descuento', '0.00') }}" min="0" max="9999999999.99" step="0.01">
                        </div>

                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="total-venta">0.00</span>
                        </div>

                        <div class="field">
                            <label for="id_medio_pago">Medio de pago</label>
                            <select id="id_medio_pago" name="id_medio_pago" required>
                                <option value="">Seleccione un medio</option>
                                @foreach ($mediosPago as $medio)
                                    <option value="{{ $medio->id_medio_pago }}" data-codigo="{{ strtoupper($medio->codigo) }}" data-requiere-referencia="{{ $medio->requiere_referencia ? '1' : '0' }}" @selected((string) old('id_medio_pago') === (string) $medio->id_medio_pago)>
                                        {{ $medio->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="monto_recibido">Monto recibido</label>
                            <input id="monto_recibido" name="monto_recibido" type="number" value="{{ old('monto_recibido', '0.00') }}" required min="0" max="9999999999.99" step="0.01">
                        </div>

                        <div class="field">
                            <label for="referencia">Referencia</label>
                            <input id="referencia" name="referencia" type="text" value="{{ old('referencia') }}" maxlength="100">
                            <div class="muted" id="referencia-ayuda">Requerida para algunos medios de pago.</div>
                        </div>

                        <div class="summary-row change">
                            <span>Cambio</span>
                            <span id="cambio-venta">0.00</span>
                        </div>
                    </div>

                    <div class="note">
                        Las ventas con pago QR quedan pendientes hasta confirmar la acreditación.
                        Las ventas en efectivo descuentan stock al confirmarse.
                    </div>

                    <div class="form-actions">
                        <button class="btn" type="submit">Registrar venta</button>
                        <a class="btn btn-secondary" href="{{ route('ventas.index') }}">Cancelar</a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <template id="linea-plantilla">
        <tr class="linea">
            <td class="product-cell">
                <select name="productos[__INDEX__][id_producto]" required class="producto">
                    <option value="">Seleccione un producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_venta }}" data-stock="{{ $producto->stock_estante }}">
                            {{ $producto->nombre }} · {{ $producto->codigo }} · stock {{ number_format((float) $producto->stock_estante, 3) }}
                        </option>
                    @endforeach
                </select>
                <div class="muted stock-info"></div>
            </td>
            <td>
                <input name="productos[__INDEX__][cantidad]" type="number" value="1" required min="0.001" max="9999999999.999" step="0.001" class="cantidad">
            </td>
            <td class="precio-linea">0.00</td>
            <td class="subtotal">0.00</td>
            <td>
                <button class="btn btn-danger btn-small quitar-linea" type="button">Quitar</button>
            </td>
        </tr>
    </template>

    <script>
        const contenedorLineas = document.getElementById('lineas-venta');
        const plantillaLinea = document.getElementById('linea-plantilla');
        const campoDescuento = document.getElementById('descuento');
        const campoRecibido = document.getElementById('monto_recibido');
        const selectorMedio = document.getElementById('id_medio_pago');
        const campoReferencia = document.getElementById('referencia');
        let siguienteIndice = {{ count($lineas) }};
        let ultimoTotal = 0;

        function totalActual() {
            let subtotal = 0;

            contenedorLineas.querySelectorAll('.linea').forEach(function (fila) {
                const selector = fila.querySelector('.producto');
                const opcion = selector.options[selector.selectedIndex];
                const precio = opcion && opcion.dataset.precio ? parseFloat(opcion.dataset.precio) : 0;
                const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
                const importe = precio * cantidad;

                fila.querySelector('.precio-linea').textContent = precio.toFixed(2);
                fila.querySelector('.subtotal').textContent = importe.toFixed(2);
                fila.querySelector('.stock-info').textContent = opcion && opcion.dataset.stock
                    ? 'Disponible en estante: ' + parseFloat(opcion.dataset.stock).toFixed(3)
                    : '';

                subtotal += importe;
            });

            const descuento = parseFloat(campoDescuento.value) || 0;
            const total = Math.max(0, subtotal - descuento);

            document.getElementById('subtotal-venta').textContent = subtotal.toFixed(2);
            document.getElementById('total-venta').textContent = total.toFixed(2);

            return total;
        }

        function actualizarCobro() {
            const total = totalActual();
            const opcionMedio = selectorMedio.options[selectorMedio.selectedIndex];
            const codigo = opcionMedio ? opcionMedio.dataset.codigo : '';
            const recibidoActual = parseFloat(campoRecibido.value) || 0;

            if (codigo !== 'EFECTIVO' && (recibidoActual === 0 || Math.abs(recibidoActual - ultimoTotal) < 0.001)) {
                campoRecibido.value = total.toFixed(2);
            }

            const recibido = parseFloat(campoRecibido.value) || 0;
            const cambio = codigo === 'EFECTIVO' ? Math.max(0, recibido - total) : 0;

            document.getElementById('cambio-venta').textContent = cambio.toFixed(2);
            document.getElementById('referencia-ayuda').textContent = opcionMedio && opcionMedio.dataset.requiereReferencia === '1'
                ? 'Este medio requiere referencia.'
                : 'Requerida para algunos medios de pago.';

            ultimoTotal = total;
        }

        function prepararFila(fila) {
            fila.querySelectorAll('.producto, .cantidad').forEach(function (campo) {
                campo.addEventListener('change', actualizarCobro);
                campo.addEventListener('input', actualizarCobro);
            });

            fila.querySelector('.quitar-linea').addEventListener('click', function () {
                if (contenedorLineas.querySelectorAll('.linea').length > 1) {
                    fila.remove();
                } else {
                    fila.querySelector('.producto').value = '';
                    fila.querySelector('.cantidad').value = '1';
                }

                actualizarCobro();
            });
        }

        document.getElementById('agregar-linea').addEventListener('click', function () {
            const html = plantillaLinea.innerHTML.replace(/__INDEX__/g, String(siguienteIndice));
            siguienteIndice += 1;
            contenedorLineas.insertAdjacentHTML('beforeend', html);
            prepararFila(contenedorLineas.lastElementChild);
            actualizarCobro();
        });

        campoDescuento.addEventListener('input', actualizarCobro);
        campoRecibido.addEventListener('input', actualizarCobro);
        selectorMedio.addEventListener('change', actualizarCobro);

        contenedorLineas.querySelectorAll('.linea').forEach(prepararFila);
        actualizarCobro();
    </script>
@endsection
