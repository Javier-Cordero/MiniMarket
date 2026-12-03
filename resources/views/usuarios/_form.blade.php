@php($usuario = $usuario ?? null)
@php($requiere2fa = old('requiere_2fa', $usuario?->requiere_2fa ?? false))
@php($estaActivo = old('activo', $usuario?->activo ?? true))

<div class="form-grid">
    <div class="field">
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $usuario?->nombre) }}" required maxlength="100">
    </div>

    <div class="field">
        <label for="apellido">Apellido</label>
        <input id="apellido" name="apellido" type="text" value="{{ old('apellido', $usuario?->apellido) }}" maxlength="100">
    </div>

    <div class="field">
        <label for="nombre_usuario">Nombre de usuario</label>
        <input id="nombre_usuario" name="nombre_usuario" type="text" value="{{ old('nombre_usuario', $usuario?->nombre_usuario) }}" required maxlength="50" autocomplete="username">
    </div>

    <div class="field">
        <label for="id_rol">Rol</label>
        <select id="id_rol" name="id_rol" required>
            <option value="">Seleccione un rol</option>
            @foreach ($roles as $rol)
                <option value="{{ $rol->id_rol }}" @selected((string) old('id_rol', $usuario?->id_rol) === (string) $rol->id_rol)>
                    {{ $rol->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="correo">Correo</label>
        <input id="correo" name="correo" type="email" value="{{ old('correo', $usuario?->correo) }}" maxlength="150" autocomplete="email">
    </div>

    <div class="field">
        <label for="telefono">Teléfono</label>
        <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $usuario?->telefono) }}" maxlength="30" autocomplete="tel">
    </div>

    <div class="field">
        <label for="password">Contraseña {{ $usuario ? '(dejar vacío para conservar)' : '' }}</label>
        <input id="password" name="password" type="password" {{ $usuario ? '' : 'required' }} minlength="8" autocomplete="new-password">
    </div>

    <div class="field">
        <label for="password_confirmation">Confirmar contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" {{ $usuario ? '' : 'required' }} minlength="8" autocomplete="new-password">
    </div>

    <div class="field">
        <label for="requiere_2fa">Doble verificación</label>
        <select id="requiere_2fa" name="requiere_2fa" required>
            <option value="0" @selected(! (bool) $requiere2fa)>No</option>
            <option value="1" @selected((bool) $requiere2fa)>Sí</option>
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

<div class="form-actions">
    <button class="btn" type="submit">{{ $usuario ? 'Actualizar usuario' : 'Crear usuario' }}</button>
    <a class="btn btn-secondary" href="{{ route('usuarios.index') }}">Cancelar</a>
</div>
