<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RegistraAuditoria;
use App\Models\Caja;
use App\Models\Devolucion;
use App\Models\TurnoCaja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TurnoCajaController extends Controller
{
    use RegistraAuditoria;

    public function index(Request $request): View
    {
        $usuario = $request->user();

        $turnoAbierto = TurnoCaja::query()
            ->with('caja')
            ->where('id_usuario', $usuario->id_usuario)
            ->where('estado', 'ABIERTA')
            ->latest('id_turno')
            ->first();

        $resumen = $turnoAbierto ? $this->resumenTurno($turnoAbierto) : null;

        $ventasTurno = $turnoAbierto
            ? $turnoAbierto->ventas()->with('cliente')->latest('fecha_hora')->limit(10)->get()
            : collect();

        $ultimosCierres = TurnoCaja::query()
            ->with('caja')
            ->where('id_usuario', $usuario->id_usuario)
            ->where('estado', 'CERRADA')
            ->latest('fecha_cierre')
            ->limit(5)
            ->get();

        $cajas = Caja::query()->where('activo', true)->orderBy('nombre')->get();

        return view('caja.index', compact('turnoAbierto', 'resumen', 'ventasTurno', 'ultimosCierres', 'cajas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_caja' => [
                'required',
                'integer',
                Rule::exists('caja', 'id_caja')->where('activo', true),
            ],
            'monto_inicial' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        DB::transaction(function () use ($data, $request): void {
            $usuario = $request->user();

            if (TurnoCaja::query()
                ->where('id_usuario', $usuario->id_usuario)
                ->where('estado', 'ABIERTA')
                ->lockForUpdate()
                ->exists()) {
                throw ValidationException::withMessages([
                    'id_caja' => 'Ya tiene una caja abierta. Debe cerrarla antes de abrir otra.',
                ]);
            }

            if (TurnoCaja::query()
                ->where('id_caja', $data['id_caja'])
                ->where('estado', 'ABIERTA')
                ->lockForUpdate()
                ->exists()) {
                throw ValidationException::withMessages([
                    'id_caja' => 'La caja seleccionada ya se encuentra abierta por otro usuario.',
                ]);
            }

            $turno = TurnoCaja::create([
                'id_caja' => $data['id_caja'],
                'id_usuario' => $usuario->id_usuario,
                'fecha_apertura' => now(),
                'monto_inicial' => $data['monto_inicial'],
                'estado' => 'ABIERTA',
            ]);

            $this->registrarAuditoria(
                $request,
                'turno_caja',
                'ABRIR',
                $turno->id_turno,
                null,
                Arr::except($turno->getAttributes(), ['fecha_apertura', 'fecha_cierre']),
                'Apertura de turno de caja'
            );
        });

        return redirect()
            ->route('caja.index')
            ->with('status', 'Caja abierta correctamente. Ya puede registrar ventas.');
    }

    public function cerrar(Request $request, TurnoCaja $turno): RedirectResponse
    {
        $data = $request->validate([
            'monto_declarado' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        $resumen = null;

        DB::transaction(function () use ($data, $request, $turno, &$resumen): void {
            $turno = TurnoCaja::query()->with('caja')->lockForUpdate()->findOrFail($turno->id_turno);
            $usuario = $request->user();

            if ($turno->id_usuario !== $usuario->id_usuario
                && ! in_array($usuario->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR'], true)) {
                abort(403);
            }

            if ($turno->estado !== 'ABIERTA') {
                throw ValidationException::withMessages([
                    'monto_declarado' => 'El turno seleccionado ya se encuentra cerrado.',
                ]);
            }

            $resumen = $this->resumenTurno($turno);

            if ($resumen['ventasPendientes'] > 0) {
                throw ValidationException::withMessages([
                    'monto_declarado' => 'Existen ventas pendientes en este turno. Debe confirmarlas o cancelarlas antes de cerrar la caja.',
                ]);
            }

            $anteriores = Arr::except($turno->getAttributes(), ['fecha_apertura', 'fecha_cierre']);

            $turno->forceFill([
                'fecha_cierre' => now(),
                'monto_declarado' => $data['monto_declarado'],
                'observacion' => $data['observacion'] ?? null,
                'estado' => 'CERRADA',
            ])->save();

            $this->registrarAuditoria(
                $request,
                'turno_caja',
                'CERRAR',
                $turno->id_turno,
                $anteriores,
                Arr::except($turno->getAttributes(), ['fecha_apertura', 'fecha_cierre']),
                'Cierre de turno de caja'
            );
        });

        $diferencia = round((float) $data['monto_declarado'] - (float) $resumen['efectivoEsperado'], 2);
        $mensaje = 'Caja cerrada correctamente. ';
        $mensaje .= $diferencia === 0.0
            ? 'No se registran diferencias.'
            : 'Diferencia: '.($diferencia > 0 ? 'sobrante ' : 'faltante ').number_format(abs($diferencia), 2).'.';

        return redirect()
            ->route('caja.index')
            ->with('status', $mensaje);
    }

    private function resumenTurno(TurnoCaja $turno): array
    {
        $ventas = $turno->ventas()
            ->with(['pagos.medioPago'])
            ->where('estado', 'CONFIRMADA')
            ->get();

        $pagos = $ventas
            ->flatMap(fn ($venta) => $venta->pagos)
            ->filter(fn ($pago) => $pago->estado === 'CONFIRMADO')
            ->groupBy(fn ($pago) => $pago->medioPago?->codigo ?? 'OTRO')
            ->map(fn ($grupo) => [
                'codigo' => $grupo->first()->medioPago?->codigo ?? 'OTRO',
                'nombre' => $grupo->first()->medioPago?->nombre ?? 'Otro',
                'total' => (float) $grupo->sum('monto'),
            ]);

        $devoluciones = Devolucion::query()
            ->with('medioPago')
            ->where('id_turno', $turno->id_turno)
            ->where('estado', 'REGISTRADA')
            ->get();

        $efectivoVentas = (float) ($pagos['EFECTIVO']['total'] ?? 0);
        $efectivoDevoluciones = (float) $devoluciones
            ->filter(fn ($devolucion) => $devolucion->medioPago?->codigo === 'EFECTIVO')
            ->sum('monto');

        return [
            'ventasConfirmadas' => $ventas->count(),
            'totalVentas' => (float) $ventas->sum('total'),
            'pagos' => $pagos,
            'devoluciones' => (float) $devoluciones->sum('monto'),
            'efectivoEsperado' => round((float) $turno->monto_inicial + $efectivoVentas - $efectivoDevoluciones, 2),
            'ventasPendientes' => $turno->ventas()->where('estado', 'PENDIENTE')->count(),
        ];
    }
}
