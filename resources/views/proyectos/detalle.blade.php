@extends('layouts.app')

@section('titulo', 'Detalle del Proyecto')
@section('encabezado', 'Información del Proyecto')

@section('contenido')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-3">{{ $proyecto->nombre }}</h4>

            <p><strong>ID:</strong> {{ $proyecto->id }}</p>
            <p><strong>Fecha de Inicio:</strong> {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('Y-m-d') }}</p>
            <p><strong>Estado:</strong> {{ $proyecto->estado }}</p>
            <p><strong>Responsable:</strong> {{ $proyecto->responsable }}</p>
            <p><strong>Monto:</strong> ${{ number_format($proyecto->monto, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <a href="{{ route('proyectos.edit', $proyecto->id) }}" class="btn btn-warning">Editar</a>
        <a href="{{ route('proyectos.confirmarEliminar', $proyecto->id) }}" class="btn btn-danger">Eliminar</a>
        <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
@endsection
