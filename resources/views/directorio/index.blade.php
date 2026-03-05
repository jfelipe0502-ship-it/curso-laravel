@extends('layouts.app')

@push('styles')
<style>
    .badge-activo { background: #c6f6d5; color: #22543d;
        padding: 2px 8px; border-radius: 10px; font-size: 0.9em; }
    .badge-licencia { background: #f6d496; color: #5f2b1b;
        padding: 2px 8px; border-radius: 10px; font-size: 0.9em; }
    .badge-vacaciones { background: #bee3f8; color: #2a4365;
        padding: 2px 8px; border-radius: 10px; font-size: 0.9em; }
</style>    
@endpush

@section('content')
@section('title', 'Directorio de Empleados')
    <div class="contenedor">
        <h1>Directorio de Empleados</h1>
        <a href="{{ route('directorio.create') }}" class="btn-nuevo">+ Agregar Empleado</a>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Puesto</th>
                    <th>Departamento</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empleados as $empleado)
                <tr>
                    <td>{{ $empleado['nombre'] }}</td>
                    <td>{{ $empleado['puesto'] }}</td>
                    <td>{{ $empleado['departamento'] }}</td>
                    {{-- <td><span class="badge-{{ $empleado['estatus'] }}">{{ $empleado['estatus'] }}</span></td> --}}
                    <td><span class="badge-{{ $empleado->estatus }}">{{ $empleado->estatus }}</span></td>
                    <td>
                        <a href="{{ route('directorio.show', $empleado['id']) }}">Ver</a>
                        <a href="{{ route('directorio.edit', $empleado['id']) }}">Editar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection