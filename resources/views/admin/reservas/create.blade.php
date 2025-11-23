@extends('adminlte::page')

@section('title', 'Crear Reserva')

@section('content_header')
    <h1><b>Crear Reserva</b></h1>
    <hr>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-info shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #17a2b8;">
                <h3 class="card-title">Formulario de Reserva de Equipo</h3>
            </div>

            <form method="POST" action="{{ route('reservas.store') }}">
                @csrf

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="equipo_nombre">Equipo a Reservar</label>
                        <input type="text" class="form-control" id="equipo_nombre" value="{{ $equipo->nombre }}" disabled>
                        <input type="hidden" name="equipo_id" value="{{ $equipo->id }}">
                        <small class="text-muted">Código: {{ $equipo->codigo_inventario }}</small>
                    </div>

                    <div class="form-group">
                        <label for="fecha_inicio">Fecha y Hora de Inicio de Reserva</label>
                        <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio"
                            value="{{ old('fecha_inicio') }}" required>
                        <small class="text-muted">Selecciona cuándo deseas comenzar a usar este equipo.</small>
                    </div>

                    <div class="form-group">
                        <label for="fecha_fin">Fecha y Hora de Fin de Reserva</label>
                        <input type="datetime-local" class="form-control" id="fecha_fin" name="fecha_fin"
                            value="{{ old('fecha_fin') }}" required>
                        <small class="text-muted">Selecciona cuándo terminarás de usar este equipo.</small>
                    </div>

                    <div class="form-group">
                        <label for="notas">Notas / Comentarios (Opcional)</label>
                        <textarea id="notas" name="notas" class="form-control" rows="4" placeholder="Ej: Necesito para presentación de proyecto...">{{ old('notas') }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-calendar-check"></i> Crear Reserva
                    </button>
                    <a href="{{ route('equipos.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
