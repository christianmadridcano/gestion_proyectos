@extends('layouts.app')

@section('titulo', 'Editar Proyecto')
@section('encabezado', 'Modificar Proyecto')

@section('contenido')
    <form method="POST" action="{{ route('proyectos.update', $proyecto->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control"
                   value="{{ old('nombre', $proyecto->nombre) }}" required maxlength="255">
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control"
                   value="{{ old('fecha_inicio', \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Estado</label>
            @php $est = old('estado', $proyecto->estado); @endphp
            <select name="estado" class="form-control" required>
                <option value="Planificado" {{ $est==='Planificado' ? 'selected' : '' }}>Planificado</option>
                <option value="En curso" {{ $est==='En curso' ? 'selected' : '' }}>En curso</option>
                <option value="Finalizado" {{ $est==='Finalizado' ? 'selected' : '' }}>Finalizado</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Responsable</label>
            <input type="text" name="responsable" class="form-control"
                   value="{{ old('responsable', $proyecto->responsable) }}" required maxlength="150">
        </div>

        <div class="mb-3">
            <label class="form-label">Monto</label>
            <input type="number" name="monto" class="form-control"
                   value="{{ old('monto', $proyecto->monto) }}" required step="0.01" min="0">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('proyectos.show', $proyecto->id) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection
