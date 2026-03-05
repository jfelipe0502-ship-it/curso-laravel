@extends('layouts.app')
@section('content')
@section('title', 'Editar Empleado')   
   <h1>Editar: {{ $empleado['nombre'] }}</h1>

    <form method="POST" action="/directorio/{{ $empleado['id'] }}">
        @csrf
        @method('PUT')

        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ $empleado['nombre'] }}" class="{{ $errors->has('nombre') ? 'error' : '' }}">
         @error('nombre')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Puesto</label>
        <input type="text" name="puesto" value="{{ $empleado['puesto'] }}" class="{{ $errors->has('puesto') ? 'error' : '' }}">
         @error('puesto')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Departamento</label>
        <input type="text" name="departamento" value="{{ $empleado['departamento'] }}" class="{{ $errors->has('departamento') ? 'error' : '' }}">
         @error('departamento')
            <span style="color: red;">{{ $message = 'correcto' }}</span>
        @enderror
        
        <label>Email</label>
        <input type="email" name="email" value="{{ $empleado['email'] }}" class="{{ $errors->has('email') ? 'error' : ''  }}">
         @error('email')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Telefono</label>
        <input type="text" name="telefono" value="{{ $empleado['telefono'] }}" class="{{ $errors->has('telefono') ? 'error' : ''  }}">
         @error('telefono')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Estatus</label>
        <select name="estatus">
            <option value="activo" {{ $empleado['estatus'] == 'activo' ? 'selected' : '' }}>Activo</option>
            <option value="licencia" {{ $empleado['estatus'] == 'licencia' ? 'selected' : '' }}>Licencia</option>
            <option value="vacaciones" {{ $empleado['estatus'] == 'vacaciones' ? 'selected' : '' }}>Vacaciones</option>
        </select>

        <label>Fecha de ingreso</label>
        <input type="date" name="fecha_ingreso" value="{{ $empleado['fecha_ingreso'] }}" class="{{ $errors->has('fecha_ingreso') ? 'error' : ''  }}">
         @error('fecha_ingreso')
            <span style="color: red;">{{ $message }}</span>
        @enderror
        
        <br>
        <button type="submit">Actualizar</button>
    </form>
    <br>
    <a href="{{ route('directorio.index') }}">Cancelar</a>
@endsection