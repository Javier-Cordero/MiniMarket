<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Acceso;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LoginController extends Controller
{
    private const MAX_INTENTOS = 5;

    private const MINUTOS_BLOQUEO = 15;

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nombre_usuario' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $usuario = Usuario::where('nombre_usuario', $credentials['nombre_usuario'])->first();

        if (! $usuario) {
            Log::warning('Intento de inicio de sesión con usuario inexistente.', [
                'nombre_usuario' => $credentials['nombre_usuario'],
                'ip' => $request->ip(),
            ]);

            return back()
                ->withErrors(['nombre_usuario' => 'Las credenciales no coinciden.'])
                ->onlyInput('nombre_usuario');
        }

        if (! $usuario->activo) {
            $this->registrarAcceso($usuario, 'BLOQUEADO', $request, 'Cuenta desactivada');

            return back()
                ->withErrors(['nombre_usuario' => 'La cuenta está desactivada. Consulte al administrador.'])
                ->onlyInput('nombre_usuario');
        }

        if ($usuario->bloqueado_hasta && $usuario->bloqueado_hasta->isFuture()) {
            $this->registrarAcceso($usuario, 'BLOQUEADO', $request, 'Cuenta bloqueada temporalmente');

            return back()
                ->withErrors(['nombre_usuario' => 'La cuenta está bloqueada temporalmente. Intente más tarde o consulte al administrador.'])
                ->onlyInput('nombre_usuario');
        }

        if ($usuario->bloqueado_hasta && $usuario->bloqueado_hasta->isPast()) {
            $usuario->bloqueado_hasta = null;
            $usuario->intentos_fallidos = 0;
        }

        if (! Hash::check($credentials['password'], $usuario->password_hash)) {
            $usuario->intentos_fallidos++;

            if ($usuario->intentos_fallidos >= self::MAX_INTENTOS) {
                $usuario->intentos_fallidos = 0;
                $usuario->bloqueado_hasta = now()->addMinutes(self::MINUTOS_BLOQUEO);
                $usuario->save();

                $this->registrarAcceso($usuario, 'BLOQUEADO', $request, 'Bloqueo por intentos fallidos');

                return back()
                    ->withErrors(['nombre_usuario' => 'La cuenta fue bloqueada por demasiados intentos fallidos.'])
                    ->onlyInput('nombre_usuario');
            }

            $usuario->save();

            $this->registrarAcceso($usuario, 'FALLIDO', $request, 'Contraseña incorrecta');

            return back()
                ->withErrors(['nombre_usuario' => 'Las credenciales no coinciden.'])
                ->onlyInput('nombre_usuario');
        }

        Auth::login($usuario);

        $usuario->forceFill([
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null,
            'ultimo_acceso' => now(),
        ])->save();

        $request->session()->regenerate();

        $this->registrarAcceso($usuario, 'EXITOSO', $request);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        if ($usuario instanceof Usuario) {
            $this->registrarAcceso($usuario, 'CERRADO', $request, 'Cierre de sesión');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function registrarAcceso(Usuario $usuario, string $resultado, Request $request, ?string $detalle = null): void
    {
        Acceso::create([
            'id_usuario' => $usuario->id_usuario,
            'fecha_hora' => now(),
            'ip' => $request->ip(),
            'dispositivo' => substr((string) $request->userAgent(), 0, 150),
            'ubicacion' => null,
            'desde_fuera' => false,
            'segundo_factor' => false,
            'resultado' => $resultado,
            'detalle' => $detalle,
        ]);
    }
}
