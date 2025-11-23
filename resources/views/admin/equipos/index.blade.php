@extends('adminlte::page')

@section('content_header')
    <h1><b>Listado de Equipos</b></h1>
    <hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary shadow-lg rounded-lg">
            <div class="card-header text-white rounded-t-lg" style="background-color: #007bff;">
                <h3 class="card-title">Equipos Registrados</h3>
                <div class="card-tools">
                    {{-- El botón "Crear Nuevo" solo es visible para roles autorizados --}}
                    @role(['ADMINISTRADOR', 'ENCARGADO'])
                        <a href="{{ url('equipos/create') }}" class="btn btn-primary">Crear Nuevo</a>
                    @endrole
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <tr>
                            <th style="text-align: center">Nro</th>
                            <th style="text-align: center">Nombre</th>
                            <th style="text-align: center">Código de Inventario</th>
                            <th style="text-align: center">Estado</th>
                            <th style="text-align: center">Reserva Confirmada</th>
                            <th style="text-align: center">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $contador = 1;
                        @endphp
                        @foreach($equipos as $equipo)
                        <tr>
                            <td style="text-align: center">{{ $contador++ }}</td>
                            <td>{{ $equipo->nombre }}</td>
                            <td>{{ $equipo->codigo_inventario }}</td>
                            <td style="text-align: center;">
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
                            <td style="text-align: center; font-size: 14px;">
                                @php
                                    $rc = $equipo->reserva_confirmada;
                                    $pa = $equipo->prestamo_activo ?? null;
                                @endphp

                                @if($rc)
                                    <div style="line-height:1.3;">
                                        <strong>{{ $rc->usuario->name }}</strong>
                                        <div style="font-size:13px;">Reservado: {{ \Carbon\Carbon::parse($rc->fecha_inicio)->format('d/m/Y H:i') }} — {{ \Carbon\Carbon::parse($rc->fecha_fin)->format('d/m/Y H:i') }}</div>
                                    </div>
                                @endif

                                @if($pa)
                                    <div style="line-height:1.3; margin-top:6px;">
                                        <strong>{{ $pa->usuario->name }}</strong>
                                        <div style="font-size:13px;">Prestado: {{ \Carbon\Carbon::parse($pa->fecha_prestamo)->format('d/m/Y H:i') }} — {{ \Carbon\Carbon::parse($pa->fecha_devolucion_programada)->format('d/m/Y H:i') }}</div>
                                    </div>
                                @endif

                                @if(! $rc && ! $pa)
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div class="btn-group" role="group" aria-label="Acciones de equipo">
                                    {{-- El botón "Ver" es visible para todos los roles --}}
                                    <a href="{{ route('equipos.show', $equipo->id) }}" style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm" title="Ver"><i class="fas fa-eye"></i></a>

                                    {{-- El botón "Reservar" sólo está disponible si el equipo está disponible --}}
                                    @if($equipo->estado === 'disponible')
                                        <a href="{{ route('reservas.create', $equipo->id) }}" class="btn btn-warning btn-sm" title="Reservar"><i class="fas fa-calendar-plus"></i></a>
                                    @else
                                        <button class="btn btn-warning btn-sm" disabled title="No disponible para reservar"><i class="fas fa-calendar-plus"></i></button>
                                    @endif

                                    {{-- Botón Enviar a Mantenimiento (solo ADMINISTRADOR o ENCARGADO) --}}
                                    @role(['ADMINISTRADOR', 'ENCARGADO'])
                                        @if($equipo->estado !== 'en_mantenimiento')
                                            <form action="{{ route('equipos.mantenimiento', $equipo->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn btn-default btn-sm" title="Enviar a mantenimiento" onclick="return confirm('Enviar equipo a mantenimiento?')">
                                                    <i class="fas fa-tools"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('equipos.mantenimiento.close', $equipo->id) }}" method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" title="Cerrar mantenimiento" onclick="return confirm('Cerrar mantenimiento y dejar disponible?')">
                                                    <i class="fas fa-check-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endrole

                                    {{-- Los botones "Editar" y "Eliminar" solo son visibles para roles autorizados --}}
                                    @role(['ADMINISTRADOR', 'ENCARGADO'])
                                        <a href="{{ route('equipos.edit', $equipo->id) }}" class="btn btn-success btn-sm" title="Editar"><i class="fas fa-pencil-alt"></i></a>
                                        
                                        <form action="{{ route('equipos.destroy', $equipo->id) }}" 
                                            method="post" 
                                            onsubmit="preguntarEquipo{{$equipo->id}}(event)" 
                                            id="miFormularioEquipo{{$equipo->id}}" 
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0px 4px 4px 0px" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endrole
                                </div>
                            </td>
                            
                        <script>
                            function preguntarEquipo{{$equipo->id}}(event) {
                                event.preventDefault();
                                Swal.fire({
                                    title: '¿Desea eliminar este registro?',
                                    text: 'Esta acción no se puede deshacer',
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonText: 'Eliminar',
                                    confirmButtonColor: '#a5161d',
                                    cancelButtonColor: '#6c757d',
                                    cancelButtonText: 'Cancelar',
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById('miFormularioEquipo{{$equipo->id}}').submit();
                                    }
                                });
                            }
                        </script>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    /* Estilos para el contenedor de los botones */
    #example1_wrapper .dt-buttons {
        background-color: transparent;
        box-shadow: none;
        border: none;
        display: flex;
        justify-content: flex-start; /* Alinea los botones a la izquierda */
        gap: 10px;
        margin-bottom: 15px;
        flex-wrap: wrap; /* Permite que los botones se ajusten en pantallas pequeñas */
    }

    /* Estilo general para los botones de la tabla */
    #example1_wrapper .btn {
        color: #fff !important; /* ⭐ FUERZA EL COLOR DE TEXTO A BLANCO ⭐ */
        border-radius: 4px;
        padding: 5px 15px;
        font-size: 14px;
        border: none !important; /* ⭐ FUERZA LA AUSENCIA DE BORDES ⭐ */
        line-height: 1.5; /* Ajuste común para centrado vertical en botones de Bootstrap */
    }

    /* Colores específicos para cada tipo de botón, forzados con !important */
    .btn-danger { background-color: #dc3545 !important; border: none !important; }
    .btn-success { background-color: #28a745 !important; border: none !important; }
    .btn-info { background-color: #17a2b8 !important; border: none !important; }
    .btn-warning { background-color: #ffc107 !important; color: #212529 !important; border: none !important; }
    .btn-default { background-color: #444444ff !important; color: #fff !important; border: none !important; }
    .btn-primary { background-color: #007bff !important; border: none !important; }
</style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            var table = $("#example1").DataTable({
                "pageLength": 10,
                "language": {
                    "sProcessing": "Procesando...",
                    "sLengthMenu": "Mostrar _MENU_ equipos",
                    "sZeroRecords": "Sin resultados encontrados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla",
                    "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ equipos",
                    "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 equipos",
                    "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "sSearch": "Buscador:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "buttons": {
                        "copy": "Copiar",
                        "csv": "CSV",
                        "excel": "Excel",
                        "pdf": "PDF",
                        "print": "Imprimir"
                    }
                },
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "dom": '<"row"<"col-md-6"lB><"col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                "buttons": [
                    @role(['Administrador', 'Encargado de Prestamo'])
                    {
                        "extend": 'copy',
                        "text": '<i class="fas fa-copy"></i> COPIAR',
                        "className": 'btn btn-default'
                    },
                    {
                        "extend": 'pdf',
                        "text": '<i class="fas fa-file-pdf"></i> PDF',
                        "className": 'btn btn-danger'
                    },
                    {
                        "extend": 'csv',
                        "text": '<i class="fas fa-file-csv"></i> CSV',
                        "className": 'btn btn-info'
                    },
                    {
                        "extend": 'excel',
                        "text": '<i class="fas fa-file-excel"></i> EXCEL',
                        "className": 'btn btn-success'
                    },
                    {
                        "extend": 'print',
                        "text": '<i class="fas fa-print"></i> IMPRIMIR',
                        "className": 'btn btn-warning'
                    }
                    @endrole
                ]
            });

            @if(session('success'))
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
            @endif
        });
    </script>
@stop