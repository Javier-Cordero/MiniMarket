@php($producto = $producto ?? null)
@php($perecedero = old('perecedero', $producto?->perecedero ?? false))
@php($estaActivo = old('activo', $producto?->activo ?? true))

<div class="form-grid">
    <div class="field">
        <label for="codigo">Código</label>
        <input id="codigo" name="codigo" type="text" value="{{ old('codigo', $producto?->codigo) }}" required maxlength="50">
    </div>

    <div class="field">
        <label for="codigo_barras">Código de barras</label>
        <input id="codigo_barras" name="codigo_barras" type="text" value="{{ old('codigo_barras', $producto?->codigo_barras) }}" maxlength="50">
    </div>

    <div class="field full">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $producto?->nombre) }}" required maxlength="150">
    </div>

    <div class="field full">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="255">{{ old('descripcion', $producto?->descripcion) }}</textarea>
    </div>

    <div class="field">
        <label for="id_categoria">Categoría</label>
        <select id="id_categoria" name="id_categoria" required>
            <option value="">Seleccione una categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id_categoria }}" @selected((string) old('id_categoria', $producto?->id_categoria) === (string) $categoria->id_categoria)>
                    {{ $categoria->nombre }}{{ $categoria->activo ? '' : ' (inactiva)' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="id_marca">Marca (opcional)</label>
        <select id="id_marca" name="id_marca">
            <option value="">Sin marca</option>
            @foreach ($marcas as $marca)
                <option value="{{ $marca->id_marca }}" @selected((string) old('id_marca', $producto?->id_marca) === (string) $marca->id_marca)>
                    {{ $marca->nombre }}{{ $marca->activo ? '' : ' (inactiva)' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="id_unidad">Unidad de medida</label>
        <select id="id_unidad" name="id_unidad" required>
            <option value="">Seleccione una unidad</option>
            @foreach ($unidades as $unidad)
                <option value="{{ $unidad->id_unidad }}" @selected((string) old('id_unidad', $producto?->id_unidad) === (string) $unidad->id_unidad)>
                    {{ $unidad->nombre }}{{ $unidad->abreviatura ? ' ('.$unidad->abreviatura.')' : '' }}{{ $unidad->activo ? '' : ' (inactiva)' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="precio_compra">Precio de compra</label>
        <input id="precio_compra" name="precio_compra" type="number" value="{{ old('precio_compra', $producto?->precio_compra ?? '0.00') }}" required min="0" max="9999999999.99" step="0.01">
    </div>

    <div class="field">
        <label for="precio_venta">Precio de venta</label>
        <input id="precio_venta" name="precio_venta" type="number" value="{{ old('precio_venta', $producto?->precio_venta ?? '0.00') }}" required min="0" max="9999999999.99" step="0.01">
    </div>

    <div class="field">
        <label for="stock_minimo">Stock mínimo</label>
        <input id="stock_minimo" name="stock_minimo" type="number" value="{{ old('stock_minimo', $producto?->stock_minimo ?? '0.000') }}" required min="0" max="9999999999.999" step="0.001">
    </div>

    <div class="field">
        <label for="dias_aviso_vencimiento">Días de aviso de vencimiento</label>
        <input id="dias_aviso_vencimiento" name="dias_aviso_vencimiento" type="number" value="{{ old('dias_aviso_vencimiento', $producto?->dias_aviso_vencimiento ?? 30) }}" required min="0" max="3650" step="1">
    </div>

    <div class="field">
        <label for="perecedero">Producto perecedero</label>
        <select id="perecedero" name="perecedero" required>
            <option value="0" @selected(! (bool) $perecedero)>No</option>
            <option value="1" @selected((bool) $perecedero)>Sí</option>
        </select>
    </div>

    <div class="field">
        <label for="activo">Estado</label>
        <select id="activo" name="activo" required>
            <option value="1" @selected((bool) $estaActivo)>Activo</option>
            <option value="0" @selected(! (bool) $estaActivo)>Inactivo</option>
        </select>
    </div>
</div>

@if ($producto)
    <div class="note">
        Stock actual: almacén {{ number_format((float) $producto->stock_almacen, 3) }} ·
        estante {{ number_format((float) $producto->stock_estante, 3) }} ·
        total {{ number_format($producto->stock_total, 3) }}.
    </div>
@endif

<div class="form-actions">
    <button class="btn" type="submit">{{ $producto ? 'Actualizar producto' : 'Crear producto' }}</button>
    <a class="btn btn-secondary" href="{{ route('productos.index') }}">Cancelar</a>
</div>
