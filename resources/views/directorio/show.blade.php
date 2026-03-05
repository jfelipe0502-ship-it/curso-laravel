@extends('layouts.app')
@section('content')
@section('title', 'Detalle del Empleado')
    <div class="tarjeta">
        <h1>{{ $empleado['nombre'] }}</h1>

        <div class="campo"><strong>Puesto:</strong> {{ $empleado['puesto'] }}</div>
        <div class="campo"><strong>Departamento:</strong> {{ $empleado['departamento'] }}</div>
        <div class="campo"><strong>Email:</strong> {{ $empleado['email'] }}</div>
        <div class="campo"><strong>Telefono:</strong> {{ $empleado['telefono'] }}</div>
        <div class="campo"><strong>Estatus:</strong> <span class="badge badge-{{ $empleado['estatus'] }}">{{ $empleado['estatus'] }}</span></div>
        <div class="campo"><strong>Fecha ingreso:</strong> {{ $empleado['fecha_ingreso'] }}</div>

        <div class="acciones">
            <a href="{{ route('directorio.edit', $empleado['id']) }}">Editar</a>
            <a href="{{ route('directorio.index') }}">Volver al listado</a>

            <form method="POST" action="{{ route('directorio.destroy', $empleado['id']) }}" style="display: inline; margin-left: 10px;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Eliminar</button>
            </form>
        </div>
    </div>
@endsection
