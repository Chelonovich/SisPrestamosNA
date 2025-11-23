@extends('adminlte::page')

@section('title', 'Detalle de Préstamo')

@section('content_header')
    <h1><b>Detalle del Préstamo: {{ $prestamo->equipo->nombre }}</b></h1>
    <hr>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-outline card-info shadow-lg rounded-lg">
                {{-- Encabezado con el color azul verdoso del ejemplo --}}
                <div class="card-header text-white rounded-t-lg" style="background-color: #17a2b8;">
                    <h3 class="card-title">Información del Préstamo</h3>
                </div>
                
                <div class="card-body p-0">
                    {{-- Estructura de tabla para el estilo de detalle --}}
                    <table class="table table-hover table-striped">
                        <tbody>
                            <tr>
                                <td style="width: 30%;"><b>Equipo Prestado</b></td>
                                <td>{{ $prestamo->equipo->nombre }} ({{ $prestamo->equipo->codigo_inventario ?? 'N/A' }})</td>
                            </tr>
                            <tr>
                                <td><b>Usuario Solicitante</b></td>
                                <td>{{ $prestamo->usuario->name }}</td>
                            </tr>
                            <tr>
                                <td><b>Fecha y Hora de Préstamo</b></td>
                                <td>{{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><b>Fecha de Devolución Programada</b></td>
                                <td>{{ \Carbon\Carbon::parse($prestamo->fecha_devolucion_programada)->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><b>Estado</b></td>
                                <td>
                                    @if($prestamo->estado == 'activo')
                                        <span class="badge badge-warning">Prestado</span>
                                    @elseif($prestamo->estado == 'devuelto')
                                        <span class="badge badge-success">Devuelto</span>
                                    @else
                                        <span class="badge badge-danger">Atrasado</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><b>Notas / Comentarios</b></td>
                                <td>{{ $prestamo->notas ?? 'Sin notas' }}</td>
                            </tr>
                            <tr>
                                <td><b>Creado</b></td>
                                <td>{{ $prestamo->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><b>Última Actualización</b></td>
                                <td>{{ $prestamo->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer">
                    <a href="{{ route('prestamos.index') }}" class="btn btn-default" style="border-color: #ced4da;">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    
                    <a href="{{ route('prestamos.edit', $prestamo) }}" class="btn btn-success float-right">
                        <i class="fas fa-pencil-alt"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- CSS personalizado para esta vista (si es necesario) --}}
@stop

@section('js')
    {{-- JS personalizado para esta vista (si es necesario) --}}
@stop