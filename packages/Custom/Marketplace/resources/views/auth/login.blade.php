@extends('marketplace::layouts.app')
@section('title','Iniciar sesión')
@section('content')
<form method="POST" action="{{ route('marketplace.login.post') }}">
    @csrf
    <div class="form-group">
        <label>Correo electrónico</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="tu@correo.com" required autofocus>
    </div>
    <div class="form-group">
        <label>Contraseña</label>
        <input type="password" name="password" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-submit">Entrar al panel</button>
</form>
@endsection
