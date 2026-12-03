<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Auditoria;
use Illuminate\Http\Request;

trait RegistraAuditoria
{
    protected function registrarAuditoria(
        Request $request,
        string $tabla,
        string $accion,
        string|int $idRegistro,
        ?array $anteriores,
        ?array $nuevos,
        string $descripcion
    ): void {
        Auditoria::create([
            'id_usuario' => $request->user()?->id_usuario,
            'tabla_afectada' => $tabla,
            'id_registro' => (string) $idRegistro,
            'accion' => $accion,
            'descripcion' => $descripcion,
            'datos_anteriores' => $anteriores === null ? null : json_encode($anteriores, JSON_UNESCAPED_UNICODE),
            'datos_nuevos' => $nuevos === null ? null : json_encode($nuevos, JSON_UNESCAPED_UNICODE),
            'ip' => $request->ip(),
            'dispositivo' => substr((string) $request->userAgent(), 0, 150),
            'fecha_hora' => now(),
        ]);
    }
}
