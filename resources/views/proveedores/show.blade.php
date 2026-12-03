@extends('layouts.app')

@section('title', 'Detalle de proveedor')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $proveedor->nombre }}</h1>
                <p class="muted">Datos del proveedor, productos y documentos de compra.</p>
            </div>
            <span class="badge {{ $proveedor->activo ? 'badge-on' : 'badge-off' }}">
                {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Documento</dt>
            <dd>{{ $proveedor->documento }}</dd>

            <dt>Contacto</dt>
            <dd>{{ $proveedor->contacto ?? '—' }}</dd>

            <dt>Teléfono</dt>
            <dd>{{ $proveedor->telefono ?? '—' }}</dd>

            <dt>Correo</dt>
            <dd>{{ $proveedor->correo ?? '—' }}</dd>

            <dt>Dirección</dt>
            <dd>{{ $proveedor->direccion ?? '—' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('proveedores.edit', $proveedor) }}">Editar</a>
            <a class="btn btn-secondary" href="{{ route('compras.create', ['id_proveedor' => $proveedor->id_proveedor]) }}">Nueva orden de compra</a>
            <a class="btn btn-secondary" href="{{ route('recepciones.create') }}">Registrar recepción</a>
            <a class="btn btn-secondary" href="{{ route('proveedores.index') }}">Volver al listado</a>
        </div>
    </div>

    <div class="card">
        <h2>Productos asociados</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Código</th>
                        <th>Precio de compra</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedor->productos as $producto)
                        <tr>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ number_format((float) $producto->pivot->precio_compra, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="muted">No hay productos asociados a este proveedor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Últimas órdenes de compra</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedor->ordenesCompra as $orden)
                        <tr>
                            <td>{{ $orden->numero }}</td>
                            <td>{{ $orden->fecha_emision?->format('d/m/Y') }}</td>
                            <td>{{ number_format((float) $orden->total, 2) }}</td>
                            <td>{{ $orden->estado }}</td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="{{ route('compras.show', $orden) }}">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">El proveedor todavía no tiene órdenes de compra.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2>Últimas recepciones</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedor->recepciones as $recepcion)
                        <tr>
                            <td>{{ $recepcion->numero }}</td>
                            <td>{{ $recepcion->fecha_hora?->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format((float) $recepcion->total, 2) }}</td>
                            <td>{{ $recepcion->estado }}</td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="{{ route('recepciones.show', $recepcion) }}">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">El proveedor todavía no tiene recepciones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
