@extends('marketplace::layouts.auth')
@section('title','Crear cuenta de vendedor')
@section('content')
<form method="POST" action="{{ route('marketplace.register.post') }}">
    @csrf
    <div class="form-row">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="Juan" required>
        </div>
        <div class="form-group">
            <label>Apellido</label>
            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Pérez" required>
        </div>
    </div>
    <div class="form-group">
        <label>Correo electrónico</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="tu@correo.com" required>
    </div>
    <div class="form-group">
        <label>Nombre de tu tienda</label>
        <input type="text" name="shop_name" value="{{ old('shop_name') }}" placeholder="Ej: Tienda de Juan" required>
    </div>
    <div class="form-group">
        <label>Descripción de tu tienda <span style="color:var(--muted)">(opcional)</span></label>
        <input type="text" name="shop_description" value="{{ old('shop_description') }}" placeholder="Describe brevemente tu tienda">
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="Mínimo 8 caracteres" required>
        </div>
        <div class="form-group">
            <label>Confirmar contraseña</label>
            <input type="password" name="password_confirmation" placeholder="Repite la contraseña" required>
        </div>
    </div>
    <button type="submit" class="btn-submit">Crear cuenta de vendedor</button>
    <p style="text-align:center;font-size:12px;color:var(--muted);margin-top:14px">
        Tu cuenta será revisada antes de ser activada.
    </p>
</form>
@endsection
