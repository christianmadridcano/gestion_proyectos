@extends('layouts.app')

@section('titulo', 'Crear Proyecto')
@section('encabezado', 'Nuevo Proyecto')

@section('contenido')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('proyectos.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nombre del Proyecto</label>
                    <input type="text" name="nombre" class="form-control"
                           value="{{ old('nombre') }}" required maxlength="255">
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control"
                           value="{{ old('fecha_inicio') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    @php $est = old('estado'); @endphp
                    <select name="estado" class="form-control" required>
                        <option value="Planificado" {{ $est==='Planificado' ? 'selected' : '' }}>Planificado</option>
                        <option value="En curso" {{ $est==='En curso' ? 'selected' : '' }}>En curso</option>
                        <option value="Finalizado" {{ $est==='Finalizado' ? 'selected' : '' }}>Finalizado</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Responsable</label>
                    <input type="text" name="responsable" class="form-control"
                           value="{{ old('responsable') }}" required maxlength="150">
                </div>

                {{-- Componente UF (referencia) --}}
                <div class="mb-3">
                    <label class="form-label">Valor UF del día (referencia):</label>
                    <div id="uf-container" class="alert alert-info fw-bold text-center">
                        Cargando valor UF...
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" name="monto" class="form-control"
                           value="{{ old('monto') }}" required step="0.01" min="0">
                </div>

                {{-- Mientras no integremos Auth/JWT, usamos created_by=1 (lo cambiaremos por el id del usuario autenticado) --}}
                <input type="hidden" name="created_by" value="{{ old('created_by', 1) }}">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Crear</button>
                    <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('https://mindicador.cl/api/uf')
                .then(response => response.json())
                .then(data => {
                    const uf = data.serie && data.serie.length ? data.serie[0].valor : null;
                    document.getElementById('uf-container').innerText =
                        uf ? `UF: ${Number(uf).toLocaleString('es-CL', { style: 'currency', currency: 'CLP' })}`
                           : 'No se pudo obtener el valor UF';
                })
                .catch(() => {
                    document.getElementById('uf-container').innerText = 'No se pudo obtener el valor UF';
                });
        });
    </script>
    @endpush
@endsection
