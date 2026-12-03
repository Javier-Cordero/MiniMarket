<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->input('q', ''));

        $usuarios = Usuario::query()
            ->with('rol')
            ->when($busqueda !== '', function ($query) use ($busqueda): void {
                $query->where(function ($query) use ($busqueda): void {
                    $query->where('nombre', 'like', "%{$busqueda}%")
                        ->orWhere('apellido', 'like', "%{$busqueda}%")
                        ->orWhere('nombre_usuario', 'like', "%{$busqueda}%")
                        ->orWhere('correo', 'like', "%{$busqueda}%");
                });
            })
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->paginate(15)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'busqueda'));
    }

    public function create(): View
    {
        return view('usuarios.create', [
            'roles' => $this->roles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $usuario = DB::transaction(function () use ($data, $request): Usuario {
            $usuario = Usuario::create([
                'id_rol' => $data['id_rol'],
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'] ?? null,
                'nombre_usuario' => $data['nombre_usuario'],
                'correo' => $data['correo'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'password_hash' => $data['password'],
                'requiere_2fa' => (bool) $data['requiere_2fa'],
                'intentos_fallidos' => 0,
                'activo' => (bool) $data['activo'],
            ]);

            $this->registrarAuditoria($request, 'CREAR', $usuario, null, $this->datosAuditoria($usuario));

            return $usuario;
        });

        return redirect()
            ->route('usuarios.show', $usuario)
            ->with('status', 'Usuario creado correctamente.');
    }

    public function show(Usuario $usuario): View
    {
        $usuario->loadMissing('rol');

        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario): View
    {
        return view('usuarios.edit', [
            'usuario' => $usuario,
            'roles' => $this->roles(),
        ]);
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $data = $this->validatedData($request, $usuario);

        if ($usuario->is($request->user()) && ! (bool) $data['activo']) {
            return back()
                ->withErrors(['activo' => 'No puede desactivar su propia cuenta.'])
                ->withInput();
        }

        DB::transaction(function () use ($data, $request, $usuario): void {
            $anteriores = $this->datosAuditoria($usuario);

            $usuario->fill([
                'id_rol' => $data['id_rol'],
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'] ?? null,
                'nombre_usuario' => $data['nombre_usuario'],
                'correo' => $data['correo'] ?? null,
                'telefono' => $data['telefono'] ?? null,
                'requiere_2fa' => (bool) $data['requiere_2fa'],
                'activo' => (bool) $data['activo'],
            ]);

            if (! empty($data['password'])) {
                $usuario->password_hash = $data['password'];
            }

            $usuario->save();

            $this->registrarAuditoria($request, 'ACTUALIZAR', $usuario, $anteriores, $this->datosAuditoria($usuario));
        });

        return redirect()
            ->route('usuarios.show', $usuario)
            ->with('status', 'Usuario actualizado correctamente.');
    }

    public function destroy(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($usuario->is($request->user())) {
            return back()->withErrors(['general' => 'No puede desactivar su propia cuenta.']);
        }

        DB::transaction(function () use ($request, $usuario): void {
            $anteriores = $this->datosAuditoria($usuario);

            $usuario->forceFill([
                'activo' => false,
                'intentos_fallidos' => 0,
                'bloqueado_hasta' => null,
            ])->save();

            $this->registrarAuditoria($request, 'DESACTIVAR', $usuario, $anteriores, $this->datosAuditoria($usuario));
        });

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'Usuario desactivado. Su historial se conserva.');
    }

    public function activar(Request $request, Usuario $usuario): RedirectResponse
    {
        DB::transaction(function () use ($request, $usuario): void {
            $anteriores = $this->datosAuditoria($usuario);

            $usuario->forceFill([
                'activo' => true,
                'intentos_fallidos' => 0,
                'bloqueado_hasta' => null,
            ])->save();

            $this->registrarAuditoria($request, 'ACTIVAR', $usuario, $anteriores, $this->datosAuditoria($usuario));
        });

        return redirect()
            ->route('usuarios.show', $usuario)
            ->with('status', 'Usuario activado correctamente.');
    }

    private function validatedData(Request $request, ?Usuario $usuario = null): array
    {
        $reglaUsuarioUnico = Rule::unique('usuario', 'nombre_usuario');
        $reglaCorreoUnico = Rule::unique('usuario', 'correo');

        if ($usuario) {
            $reglaUsuarioUnico->ignore($usuario->id_usuario, 'id_usuario');
            $reglaCorreoUnico->ignore($usuario->id_usuario, 'id_usuario');
        }

        return $request->validate([
            'id_rol' => ['required', 'integer', 'exists:rol,id_rol'],
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['nullable', 'string', 'max:100'],
            'nombre_usuario' => ['required', 'string', 'max:50', $reglaUsuarioUnico],
            'correo' => ['nullable', 'email', 'max:150', $reglaCorreoUnico],
            'telefono' => ['nullable', 'string', 'max:30'],
            'password' => $usuario
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
            'requiere_2fa' => ['required', 'boolean'],
            'activo' => ['required', 'boolean'],
        ]);
    }

    private function roles(): Collection
    {
        return Rol::query()
            ->where('activo', true)
            ->orderBy('nombre')
            ->get();
    }

    private function datosAuditoria(Usuario $usuario): array
    {
        return Arr::except($usuario->getAttributes(), [
            'password_hash',
            'creado_en',
            'actualizado_en',
        ]);
    }

    private function registrarAuditoria(
        Request $request,
        string $accion,
        Usuario $usuario,
        ?array $anteriores,
        ?array $nuevos
    ): void {
        Auditoria::create([
            'id_usuario' => $request->user()?->id_usuario,
            'tabla_afectada' => 'usuario',
            'id_registro' => (string) $usuario->id_usuario,
            'accion' => $accion,
            'descripcion' => 'Gestión de usuarios y roles',
            'datos_anteriores' => $anteriores === null ? null : json_encode($anteriores, JSON_UNESCAPED_UNICODE),
            'datos_nuevos' => $nuevos === null ? null : json_encode($nuevos, JSON_UNESCAPED_UNICODE),
            'ip' => $request->ip(),
            'dispositivo' => substr((string) $request->userAgent(), 0, 150),
            'fecha_hora' => now(),
        ]);
    }
}
