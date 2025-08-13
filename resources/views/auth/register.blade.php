@extends('layouts.app')

@section('titulo', 'Registro')
@section('encabezado', 'Registro de Usuario')

@section('contenido')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <form id="reg-form">
          @csrf
          <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="name" class="form-control" required maxlength="100">
          </div>
          <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Clave</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Crear cuenta</button>
            <a href="{{ url('/login') }}" class="btn btn-secondary">Ya tengo cuenta</a>
          </div>
        </form>
      </div>
    </div>

    <div class="mt-3">
      <label class="form-label">Respuesta</label>
      <pre id="reg-resp" class="bg-light p-3 border rounded" style="min-height:100px"></pre>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('reg-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const body = new FormData(e.target);
  const r = await fetch('{{ url('/api/register') }}', { method: 'POST', body });
  const data = await r.json();
  if (data.token) localStorage.setItem('jwt', data.token);
  document.getElementById('reg-resp').textContent = JSON.stringify(data, null, 2);
});
</script>
@endpush
