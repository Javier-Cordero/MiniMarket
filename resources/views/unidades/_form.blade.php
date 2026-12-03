@php($unidad = $unidad ?? null)
@php($estaActiva = old('activo', $unidad?->activo ?? true))

<div class="form-grid">
    <div class="field">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $unidad?->nombre) }}" required maxlength="50">
    </div>

    <div class="field">
        <label for="abreviatura">Abreviatura</label>
        <input id="abreviatura" name="abreviatura" type="text" value="{{ old('abreviatura', $unidad?->abreviatura) }}" maxlength="10">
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
    <button class="btn" type="submit">{{ $unidad ? 'Actualizar unidad' : 'Crear unidad' }}</button>
    <a class="btn btn-secondary" href="{{ route('unidades.index') }}">Cancelar</a>
</div>
