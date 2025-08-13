@extends('layouts.app')

@section('titulo', 'Inicio de Sesión')
@section('encabezado', 'Inicio de Sesión')

@section('contenido')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        <form id="login-form">
          @csrf
          <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Clave</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary" type="submit">Ingresar</button>
            <a href="{{ url('/register') }}" class="btn btn-secondary">Registrarme</a>
          </div>
        </form>
      </div>
    </div>

    <div class="mt-3">
      <label class="form-label">Respuesta</label>
      <pre id="login-resp" class="bg-light p-3 border rounded" style="min-height:100px"></pre>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const body = new FormData(e.target);
  const r = await fetch('{{ url('/api/login') }}', { method: 'POST', body });
  const data = await r.json();
  if (data.token) localStorage.setItem('jwt', data.token);
  document.getElementById('login-resp').textContent = JSON.stringify(data, null, 2);
});
</script>
@endpush
