@extends('layouts.app')

@section('titulo', 'Eliminar Proyecto')
@section('encabezado', 'Confirmar Eliminación')

@section('contenido')
    <div class="alert alert-warning">
        <p>¿Estás seguro que deseas eliminar el proyecto
            <strong>{{ $proyecto->nombre }}</strong> (ID: {{ $proyecto->id }})?</p>
    </div>

    <form method="POST" action="{{ route('proyectos.destroy', $proyecto->id) }}">
        @csrf
        @method('DELETE')

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger">Sí, eliminar</button>
            <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
