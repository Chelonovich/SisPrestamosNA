@extends('adminlte::page')

@section('content_header')
    <h1><b>Detalles del Equipo</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #17a2b8;">
                <h3 class="card-title">Información del Equipo</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <tbody>
                        <tr>
                            <th style="width: 200px;">Nombre</th>
                            <td>{{ $equipo->nombre }}</td>
                        </tr>
                        <tr>
                            <th>Código de Inventario</th>
                            <td>{{ $equipo->codigo_inventario }}</td>
                        </tr>
                        <tr>
                            <th>Estado</th>
                            <td>
                                @if($equipo->tiene_reserva)
                                    <span class="badge badge-info">Reservado</span>
                                @elseif($equipo->estado == 'disponible')
                                    <span class="badge badge-success">Disponible</span>
                                @elseif($equipo->estado == 'prestado')
                                    <span class="badge badge-warning">Prestado</span>
                                @elseif($equipo->estado == 'reservado')
                                    <span class="badge badge-info">Reservado</span>
                                @elseif($equipo->estado == 'en_mantenimiento')
                                    <span class="badge badge-danger">En mantenimiento</span>
                                @else
                                    <span class="badge badge-secondary">{{ $equipo->estado }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Creado</th>
                            <td>{{ $equipo->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Última Actualización</th>
                            <td>{{ $equipo->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Reserva Confirmada</th>
                            <td>
                                @if($equipo->reserva_confirmada)
                                    <strong>Usuario:</strong> {{ $equipo->reserva_confirmada->usuario->name }} ({{ $equipo->reserva_confirmada->usuario->email }})<br>
                                    <strong>Desde:</strong> {{ \Carbon\Carbon::parse($equipo->reserva_confirmada->fecha_inicio)->format('d/m/Y H:i') }}<br>
                                    <strong>Hasta:</strong> {{ \Carbon\Carbon::parse($equipo->reserva_confirmada->fecha_fin)->format('d/m/Y H:i') }}<br>
                                    <strong>Duración:</strong> 
                                    @php
                                        $inicio = \Carbon\Carbon::parse($equipo->reserva_confirmada->fecha_inicio);
                                        $fin = \Carbon\Carbon::parse($equipo->reserva_confirmada->fecha_fin);
                                        $duracion = $fin->diff($inicio);
                                        echo $duracion->h . 'h ' . $duracion->i . 'min';
                                    @endphp
                                    <br>
                                    <strong>Notas:</strong> {{ $equipo->reserva_confirmada->notas ?? 'Sin notas' }}
                                @else
                                    <span class="text-muted">No hay reservas confirmadas</span>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>Préstamo Activo</th>
                            <td>
                                @if($equipo->prestamo_activo)
                                    <strong>Usuario:</strong> {{ $equipo->prestamo_activo->usuario->name }} ({{ $equipo->prestamo_activo->usuario->email }})<br>
                                    <strong>Desde:</strong> {{ \Carbon\Carbon::parse($equipo->prestamo_activo->fecha_prestamo)->format('d/m/Y H:i') }}<br>
                                    <strong>Hasta:</strong> {{ \Carbon\Carbon::parse($equipo->prestamo_activo->fecha_devolucion_programada)->format('d/m/Y H:i') }}<br>
                                    <strong>Duración:</strong> 
                                    @php
                                        $inicioP = \Carbon\Carbon::parse($equipo->prestamo_activo->fecha_prestamo);
                                        $finP = \Carbon\Carbon::parse($equipo->prestamo_activo->fecha_devolucion_programada);
                                        $duracionP = $finP->diff($inicioP);
                                        echo $duracionP->d ? $duracionP->d . 'd ' : '';
                                        echo $duracionP->h . 'h ' . $duracionP->i . 'min';
                                    @endphp
                                    <br>
                                    <strong>Notas:</strong> {{ $equipo->prestamo_activo->notas ?? 'Sin notas' }}
                                @else
                                    <span class="text-muted">No hay préstamos activos</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('equipos.index') }}" class="btn btn-default">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>

                @role(['ADMINISTRADOR', 'ENCARGADO'])
                    @if($equipo->estado !== 'en_mantenimiento')
                        <form action="{{ route('equipos.mantenimiento', $equipo->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-default" onclick="return confirm('Enviar equipo a mantenimiento?')">
                                <i class="fas fa-tools"></i> Enviar a mantenimiento
                            </button>
                        </form>
                    @else
                        <form action="{{ route('equipos.mantenimiento.close', $equipo->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Cerrar mantenimiento y dejar disponible?')">
                                <i class="fas fa-check-circle"></i> Cerrar mantenimiento
                            </button>
                        </form>
                    @endif
                @endrole
            </div>
        </div>
    </div>
</div>
@stop