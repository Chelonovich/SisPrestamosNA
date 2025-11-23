
@extends('adminlte::page')

@section('title', 'Editar Préstamo')

@section('content_header')
    <h1><b>Editar Préstamo</b></h1>
    <hr>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-outline card-success shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #28a745;">
                <h3 class="card-title">Formulario de Edición de Préstamo</h3>
            </div>

            <form method="POST" action="{{ route('prestamos.update', $prestamo->id) }}">
                @csrf
                @method('PUT')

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
                        <label for="equipo_id">Equipo</label>
                        <select name="equipo_id" id="equipo_id" class="form-control" required>
                            <option value="">-- Seleccione un equipo --</option>
                            @foreach($equipos as $equipo)
                                <option value="{{ $equipo->id }}"
                                    {{ old('equipo_id', $prestamo->equipo_id) == $equipo->id ? 'selected' : '' }}>
                                    {{ $equipo->nombre }} ({{ $equipo->codigo_inventario ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="usuario_id">Usuario</label>
                        <select name="usuario_id" id="usuario_id" class="form-control" required>
                            <option value="">-- Seleccione un usuario --</option>
                            @foreach($usuarios as $usuario)
                                <option value="{{ $usuario->id }}"
                                    {{ old('usuario_id', $prestamo->usuario_id) == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_prestamo">Fecha y Hora de Préstamo</label>
                                <input type="datetime-local" class="form-control" id="fecha_prestamo" name="fecha_prestamo"
                                    value="{{ old('fecha_prestamo', $prestamo->fecha_prestamo ? date('Y-m-d\TH:i', strtotime($prestamo->fecha_prestamo)) : '') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_devolucion_programada">Fecha de Devolución Programada</label>
                                <input type="datetime-local" class="form-control" id="fecha_devolucion_programada" name="fecha_devolucion_programada"
                                    value="{{ old('fecha_devolucion_programada', $prestamo->fecha_devolucion_programada ? date('Y-m-d\TH:i', strtotime($prestamo->fecha_devolucion_programada)) : '') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <select class="form-control" id="estado" name="estado" required>
                            <option value="activo" {{ old('estado', $prestamo->estado) == 'activo' ? 'selected' : '' }}>Activo (Prestado)</option>
                            <option value="devuelto" {{ old('estado', $prestamo->estado) == 'devuelto' ? 'selected' : '' }}>Devuelto</option>
                            <option value="atrasado" {{ old('estado', $prestamo->estado) == 'atrasado' ? 'selected' : '' }}>Atrasado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notas">Notas / Comentarios</label>
                        <textarea id="notas" name="notas" class="form-control" rows="4" placeholder="Observaciones...">{{ old('notas', $prestamo->notas) }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                    <a href="{{ route('prestamos.index') }}" class="btn btn-default">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop