@extends('layouts.app')

@section('titulo', 'Listado de Proyectos')
@section('encabezado', 'Proyectos Registrados')

@section('contenido')

    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('proyectos.create') }}" class="btn btn-success">Nuevo Proyecto</a>
        <div id="uf-container" class="alert alert-info fw-bold mb-0">
            Cargando valor UF...
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Fecha Inicio</th>
                        <th>Estado</th>
                        <th>Responsable</th>
                        <th>Monto</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proyectos as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->nombre }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->fecha_inicio)->format('Y-m-d') }}</td>
                            <td>{{ $p->estado }}</td>
                            <td>{{ $p->responsable }}</td>
                            <td>${{ number_format($p->monto, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('proyectos.show', $p->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('proyectos.edit', $p->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <a href="{{ route('proyectos.confirmarEliminar', $p->id) }}" class="btn btn-danger btn-sm">Eliminar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay proyectos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-3">Total de Proyectos: <strong>{{ $proyectos->count() }}</strong></p>

@endsection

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
