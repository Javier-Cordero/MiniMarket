@php($marca = $marca ?? null)
@php($estaActiva = old('activo', $marca?->activo ?? true))

<div class="form-grid">
    <div class="field full">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $marca?->nombre) }}" required maxlength="100">
    </div>

    <div class="field">
        <label for="activo">Estado</label>
        <select id="activo" name="activo" required>
            <option value="1" @selected((bool) $estaActiva)>Activa</option>
            <option value="0" @selected(! (bool) $estaActiva)>Inactiva</option>
        </select>
    </div>
</div>

<div class="form-actions">
    <button class="btn" type="submit">{{ $marca ? 'Actualizar marca' : 'Crear marca' }}</button>
    <a class="btn btn-secondary" href="{{ route('marcas.index') }}">Cancelar</a>
</div>
