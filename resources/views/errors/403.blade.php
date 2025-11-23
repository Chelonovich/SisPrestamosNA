@extends('adminlte::page')

@section('title', '403 - Acceso denegado')

@section('content_header')
    <h1>403 - Acceso denegado</h1>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body text-center">
                <h2 class="text-danger">Usted no tiene el acceso a esta parte del Sistema</h2>
                <p class="mt-3">No está autorizado para realizar esta acción o acceder a este módulo.</p>

                <div class="mt-4">
                    <a href="{{ url()->previous() }}" class="btn btn-primary mr-2">Volver</a>
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Ir al inicio</a>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
