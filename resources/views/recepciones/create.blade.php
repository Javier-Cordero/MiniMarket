@extends('layouts.app')

@section('title', 'Nueva recepción')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Nueva recepción de mercadería</h1>
                <p class="muted">Registre el ingreso desde una orden de compra o directamente contra un proveedor.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('recepciones.index') }}">Volver al listado</a>
        </div>

        @if (! $ordenSeleccionada && $ordenes->isNotEmpty())
            <form class="inline-form" method="GET" action="{{ route('recepciones.create') }}">
                <div class="field">
                    <label for="orden">Cargar desde orden de compra</label>
                    <select id="orden" name="orden">
                        <option value="">Seleccione una orden</option>
                        @foreach ($ordenes as $orden)
                            <option value="{{ $orden->id_orden_compra }}">{{ $orden->numero }} · {{ $orden->proveedor?->nombre }} · {{ $orden->estado }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-secondary" type="submit">Cargar orden</button>
            </form>
        @endif

        <form method="POST" action="{{ route('recepciones.store') }}">
            @csrf

            <input type="hidden" name="id_orden_compra" value="{{ old('id_orden_compra', $ordenSeleccionada?->id_orden_compra) }}">

            <div class="form-grid">
                <div class="field">
                    <label for="id_proveedor">Proveedor</label>
                    @if ($ordenSeleccionada)
                        <input type="hidden" name="id_proveedor" value="{{ $ordenSeleccionada->id_proveedor }}">
                        <div class="readonly-value">{{ $ordenSeleccionada->proveedor?->nombre }} · {{ $ordenSeleccionada->proveedor?->documento }}</div>
                    @else
                        <select id="id_proveedor" name="id_proveedor" required>
                            <option value="">Seleccione un proveedor activo</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id_proveedor }}" @selected((string) old('id_proveedor') === (string) $proveedor->id_proveedor)>
                                    {{ $proveedor->nombre }} · {{ $proveedor->documento }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="field full">
                    <label for="observacion">Observación</label>
                    <textarea id="observacion" name="observacion" maxlength="255">{{ old('observacion') }}</textarea>
                </div>
            </div>

            @if ($ordenSeleccionada)
                <div class="note">
                    Orden {{ $ordenSeleccionada->numero }} en estado {{ $ordenSeleccionada->estado }}.
                    Solo puede recibir hasta la cantidad pendiente de cada producto.
                </div>

                <div class="table-wrap">
                    <table class="line-table">
                        <thead>
                            <tr>
                                <th class="product-cell">Producto</th>
                                <th>Pendiente</th>
                                <th>Cantidad recibida</th>
                                <th>Precio unitario</th>
                                <th>Lote</th>
                                <th>Vencimiento</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordenSeleccionada->detalles as $indice => $detalle)
                                @php($pendiente = max(0, (float) $detalle->cantidad - (float) $detalle->cantidad_recibida))
                                <tr>
                                    <td class="product-cell">
                                        <strong>{{ $detalle->producto?->nombre }}</strong>
                                        <div class="muted">{{ $detalle->producto?->codigo }}</div>
                                        <input type="hidden" name="detalles[{{ $indice }}][id_producto]" value="{{ $detalle->id_producto }}">
                                    </td>
                                    <td>{{ number_format($pendiente, 3) }} {{ $detalle->producto?->unidadMedida?->abreviatura }}</td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][cantidad_recibida]" type="number" value="{{ old("detalles.{$indice}.cantidad_recibida", $pendiente) }}" required min="0" max="{{ $pendiente }}" step="0.001">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][precio_unitario]" type="number" value="{{ old("detalles.{$indice}.precio_unitario", $detalle->precio_unitario) }}" required min="0" max="9999999999.99" step="0.01">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][numero_lote]" type="text" value="{{ old("detalles.{$indice}.numero_lote") }}" maxlength="50">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][fecha_vencimiento]" type="date" value="{{ old("detalles.{$indice}.fecha_vencimiento") }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="muted">Puede dejar la cantidad en cero para omitir una línea. Los productos perecederos requieren lote y fecha de vencimiento.</p>

                <div class="table-wrap">
                    <table class="line-table">
                        <thead>
                            <tr>
                                <th class="product-cell">Producto</th>
                                <th>Cantidad recibida</th>
                                <th>Precio unitario</th>
                                <th>Lote</th>
                                <th>Vencimiento</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="lineas-recepcion">
                            @foreach (old('detalles', [['id_producto' => '', 'cantidad_recibida' => '0', 'precio_unitario' => '0.00', 'numero_lote' => '', 'fecha_vencimiento' => '']]) as $indice => $linea)
                                <tr class="linea">
                                    <td class="product-cell">
                                        <select name="detalles[{{ $indice }}][id_producto]" required>
                                            <option value="">Seleccione un producto</option>
                                            @foreach ($productos as $producto)
                                                <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_compra }}" @selected((string) old("detalles.{$indice}.id_producto", $linea['id_producto'] ?? '') === (string) $producto->id_producto)>
                                                    {{ $producto->nombre }} · {{ $producto->codigo }}{{ $producto->perecedero ? ' (perecedero)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][cantidad_recibida]" type="number" value="{{ old("detalles.{$indice}.cantidad_recibida", $linea['cantidad_recibida'] ?? '0') }}" required min="0" max="9999999999.999" step="0.001">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][precio_unitario]" type="number" value="{{ old("detalles.{$indice}.precio_unitario", $linea['precio_unitario'] ?? '0.00') }}" required min="0" max="9999999999.99" step="0.01" class="precio">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][numero_lote]" type="text" value="{{ old("detalles.{$indice}.numero_lote", $linea['numero_lote'] ?? '') }}" maxlength="50">
                                    </td>
                                    <td>
                                        <input name="detalles[{{ $indice }}][fecha_vencimiento]" type="date" value="{{ old("detalles.{$indice}.fecha_vencimiento", $linea['fecha_vencimiento'] ?? '') }}">
                                    </td>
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

                <template id="linea-plantilla">
                    <tr class="linea">
                        <td class="product-cell">
                            <select name="detalles[__INDEX__][id_producto]" required>
                                <option value="">Seleccione un producto</option>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio_compra }}">
                                        {{ $producto->nombre }} · {{ $producto->codigo }}{{ $producto->perecedero ? ' (perecedero)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input name="detalles[__INDEX__][cantidad_recibida]" type="number" value="0" required min="0" max="9999999999.999" step="0.001">
                        </td>
                        <td>
                            <input name="detalles[__INDEX__][precio_unitario]" type="number" value="0.00" required min="0" max="9999999999.99" step="0.01" class="precio">
                        </td>
                        <td>
                            <input name="detalles[__INDEX__][numero_lote]" type="text" maxlength="50">
                        </td>
                        <td>
                            <input name="detalles[__INDEX__][fecha_vencimiento]" type="date">
                        </td>
                        <td>
                            <button class="btn btn-danger btn-small quitar-linea" type="button">Quitar</button>
                        </td>
                    </tr>
                </template>
            @endif

            <div class="form-actions">
                <button class="btn" type="submit">Registrar recepción</button>
                <a class="btn btn-secondary" href="{{ route('recepciones.index') }}">Cancelar</a>
            </div>
        </form>
    </div>

    @if (! $ordenSeleccionada)
        <script>
            const contenedorLineas = document.getElementById('lineas-recepcion');
            const plantillaLinea = document.getElementById('linea-plantilla');
            let siguienteIndice = contenedorLineas.querySelectorAll('.linea').length;

            function prepararFila(fila) {
                fila.querySelector('.quitar-linea').addEventListener('click', function () {
                    if (contenedorLineas.querySelectorAll('.linea').length > 1) {
                        fila.remove();
                    } else {
                        fila.querySelectorAll('select, input').forEach(function (campo) {
                            campo.value = campo.type === 'number' ? '0' : '';
                        });
                    }
                });

                const selectorProducto = fila.querySelector('select');
                const campoPrecio = fila.querySelector('.precio');

                selectorProducto.addEventListener('change', function () {
                    const opcion = selectorProducto.options[selectorProducto.selectedIndex];
                    const precio = opcion ? opcion.dataset.precio : null;

                    if (precio !== null && parseFloat(campoPrecio.value) === 0) {
                        campoPrecio.value = parseFloat(precio).toFixed(2);
                    }
                });
            }

            document.getElementById('agregar-linea').addEventListener('click', function () {
                const html = plantillaLinea.innerHTML.replace(/__INDEX__/g, String(siguienteIndice));
                siguienteIndice += 1;
                contenedorLineas.insertAdjacentHTML('beforeend', html);
                prepararFila(contenedorLineas.lastElementChild);
            });

            contenedorLineas.querySelectorAll('.linea').forEach(prepararFila);
        </script>
    @endif
@endsection
