@php($cliente = $cliente ?? null)
@php($estaActivo = old('activo', $cliente?->activo ?? true))

<div class="form-grid">
    <div class="field full">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $cliente?->nombre) }}" required maxlength="150">
    </div>

    <div class="field">
        <label for="documento">Documento</label>
        <input id="documento" name="documento" type="text" value="{{ old('documento', $cliente?->documento) }}" maxlength="30">
    </div>

    <div class="field">
        <label for="telefono">Teléfono</label>
        <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $cliente?->telefono) }}" maxlength="30">
    </div>

    <div class="field">
        <label for="correo">Correo</label>
        <input id="correo" name="correo" type="email" value="{{ old('correo', $cliente?->correo) }}" maxlength="150">
    </div>

    <div class="field">
        <label for="activo">Estado</label>
        <select id="activo" name="activo" required>
            <option value="1" @selected((bool) $estaActivo)>Activo</option>
            <option value="0" @selected(! (bool) $estaActivo)>Inactivo</option>
        </select>
    </div>

    <div class="field full">
        <label for="direccion">Dirección</label>
        <textarea id="direccion" name="direccion" maxlength="255">{{ old('direccion', $cliente?->direccion) }}</textarea>
    </div>
</div>

<div class="form-actions">
    <button class="btn" type="submit">{{ $cliente ? 'Actualizar cliente' : 'Crear cliente' }}</button>
    <a class="btn btn-secondary" href="{{ route('clientes.index') }}">Cancelar</a>
</div>
