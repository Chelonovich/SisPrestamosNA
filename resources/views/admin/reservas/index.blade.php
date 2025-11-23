@extends('adminlte::page')

@section('title', 'Mis Reservas')

@section('content_header')
    <h1><b>Mis Reservas</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #007bff;">
                <h3 class="card-title">Reservas Registradas</h3>
                <div class="card-tools">
                    <a href="{{ route('equipos.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Reserva

                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- filtros --}}
                <form method="GET" action="{{ route('reservas.index') }}" class="form-inline mb-3">
                    <div class="form-row w-100">
                        @if(!empty($usuarios))
                            <div class="col-auto">
                                <select name="user_id" class="form-control form-control-sm">
                                    <option value="">-- Todos los usuarios --</option>
                                    @foreach($usuarios as $u)
                                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }} {{ $u->email ? "({$u->email})" : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-auto">
                            <select name="estado" class="form-control form-control-sm">
                                <option value="">-- Todos los estados --</option>
                                <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="confirmada" {{ request('estado') == 'confirmada' ? 'selected' : '' }}>Confirmada</option>
                                <option value="cancelada" {{ request('estado') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <input type="datetime-local" name="date_from" class="form-control form-control-sm" placeholder="Desde" value="{{ request('date_from') }}">
                        </div>
                        <div class="col-auto">
                            <input type="datetime-local" name="date_to" class="form-control form-control-sm" placeholder="Hasta" value="{{ request('date_to') }}">
                        </div>
                        <div class="col-auto">
                            <select name="per_page" class="form-control form-control-sm">
                                <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                                <option value="15" {{ request('per_page') == '15' ? 'selected' : '' }}>15</option>
                                <option value="30" {{ request('per_page') == '30' ? 'selected' : '' }}>30</option>
                                <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
                            <a href="{{ route('reservas.index') }}" class="btn btn-secondary btn-sm">Limpiar</a>
                        </div>
                    </div>
                </form>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @if($reservas->isEmpty())
                    <div class="alert alert-info">
                        No tienes reservas registradas. <a href="{{ route('equipos.index') }}">Crear una reserva</a>
                    </div>
                @else
                    <table id="reservasTable" class="table table-bordered table-hover table-striped table-sm">
                        <thead>
                            <tr>
                                <th style="text-align: center">Nro</th>
                                <th style="text-align: center">Equipo</th>
                                @hasanyrole('ADMINISTRADOR|ENCARGADO')
                                    <th style="text-align: center">Usuario</th>
                                @endhasanyrole
                                <th style="text-align: center">Código</th>
                                <th style="text-align: center">Inicio</th>
                                <th style="text-align: center">Fin</th>
                                <th style="text-align: center">Estado</th>
                                <th style="text-align: center">Notas</th>
                                <th style="text-align: center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $start = ($reservas->currentPage() - 1) * $reservas->perPage();
                            @endphp
                            @foreach($reservas as $reserva)
                            <tr>
                                <td style="text-align: center">{{ $start + $loop->iteration }}</td>
                                <td>{{ $reserva->equipo->nombre }}</td>
                                @hasanyrole('ADMINISTRADOR|ENCARGADO')
                                    <td>{{ $reserva->usuario->name }} {{ $reserva->usuario->email ? "({$reserva->usuario->email})" : '' }}</td>
                                @endhasanyrole
                                <td>{{ $reserva->equipo->codigo_inventario }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->fecha_inicio)->format('d/m/Y H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reserva->fecha_fin)->format('d/m/Y H:i') }}</td>
                                <td style="text-align: center;">
                                    @if($reserva->estado == 'pendiente')
                                        <span class="badge badge-warning">Pendiente</span>
                                    @elseif($reserva->estado == 'confirmada')
                                        <span class="badge badge-success">Confirmada</span>
                                    @else
                                        <span class="badge badge-danger">Cancelada</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($reserva->notas, 50) ?? '-' }}</td>
                                <td style="text-align: center;">
                                    @php
                                        $isOwner = auth()->id() === $reserva->user_id;
                                        $isAdminOrEncargado = auth()->user() && auth()->user()->hasAnyRole(['ADMINISTRADOR','ENCARGADO']);
                                    @endphp

                                    @if($reserva->estado == 'pendiente')
                                        @if($isAdminOrEncargado)
                                            <form action="{{ route('reservas.confirm', $reserva->id) }}" method="POST" style="display: inline; margin-right:6px;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Confirmar esta reserva?')">
                                                    <i class="fas fa-check"></i> Confirmar
                                                </button>
                                            </form>
                                        @endif

                                        @if($isOwner || $isAdminOrEncargado)
                                            <form action="{{ route('reservas.destroy', $reserva->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('¿Deseas cancelar esta reserva?')">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </button>
                                            </form>
                                        @endif

                                    @elseif($reserva->estado == 'confirmada')
                                        @if($isAdminOrEncargado)
                                            <form action="{{ route('reservas.destroy', $reserva->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('¿Deseas cancelar esta reserva confirmada?')">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted">No disponible</span>
                                        @endif
                                    @else
                                        <span class="text-muted">No disponible</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                        <div class="d-flex justify-content-center">
                            {{ $reservas->links() }}
                        </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
    });
</script>
@stop
