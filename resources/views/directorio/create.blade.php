@extends('layouts.app')
@section('content')
@section('title', 'Nuevo Empleado')
    <h1>Nuevo Empleado</h1>

    <form method="POST" action="{{ route('directorio.store') }}">
        @csrf
        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre') }}" class="{{ $errors->has('nombre') ? 'error' : '' }}">
        @error('nombre')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Puesto</label>
        <input type="text" name="puesto" value="{{ old('puesto') }}" class="{{ $errors->has('puesto') ? 'error' : '' }}">
        @error('puesto')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Departamento</label>
        <input type="text" name="departamento" value="{{ old('departamento') }}" class="{{ $errors->has('departamento') ? 'error' : '' }}">
        @error('departamento')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'error' : ''  }}">
        @error('email')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <label>Telefono</label>
        <input type="text" name="telefono" value="{{ old('telefono') }}" class="{{ $errors->has('telefono') ? 'error' : ''  }}">
        @error('telefono')
            <span style="color: red;">{{ $message }}</span>
        @enderror
        <label>Estatus</label>
        <select name="estatus">
            <option value="activo">Activo</option>
            <option value="licencia">Licencia</option>
            <option value="vacaciones">Vacaciones</option>
        </select>

        <label>Fecha de ingreso</label>
        <input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso') }}" class="{{ $errors->has('fecha_ingreso') ? 'error' : ''  }}">
        @error('fecha_ingreso')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('directorio.index') }}">Cancelar</a>
    @endsection