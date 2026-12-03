@php($categoria = $categoria ?? null)
@php($estaActiva = old('activo', $categoria?->activo ?? true))

<div class="form-grid">
    <div class="field full">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $categoria?->nombre) }}" required maxlength="100">
    </div>

    <div class="field full">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" maxlength="255">{{ old('descripcion', $categoria?->descripcion) }}</textarea>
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
    <button class="btn" type="submit">{{ $categoria ? 'Actualizar categoría' : 'Crear categoría' }}</button>
    <a class="btn btn-secondary" href="{{ route('categorias.index') }}">Cancelar</a>
</div>
