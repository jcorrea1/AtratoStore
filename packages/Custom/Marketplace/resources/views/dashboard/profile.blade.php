@extends('marketplace::layouts.app')
@section('title','Mi Perfil')
@section('page-title','Mi Perfil')

@section('content')
<div style="max-width:700px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Información de tu tienda</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('marketplace.profile.update') }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Nombre de la tienda</label>
                        <input type="text" name="shop_name" value="{{ $seller['shop_name'] ?? '' }}" required>
                    </div>
                    <div class="form-group full">
                        <label>Descripción</label>
                        <textarea name="shop_description" placeholder="Describe tu tienda...">{{ $seller['shop_description'] ?? '' }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="phone" value="{{ $seller['phone'] ?? '' }}" placeholder="+57 300 000 0000">
                    </div>
                    <div class="form-group">
                        <label>Ciudad</label>
                        <input type="text" name="city" value="{{ $seller['city'] ?? '' }}" placeholder="Bogotá">
                    </div>
                    <div class="form-group full">
                        <label>Dirección</label>
                        <input type="text" name="address" value="{{ $seller['address'] ?? '' }}" placeholder="Calle 123 #45-67">
                    </div>
                    <div class="form-group">
                        <label>Logo de la tienda</label>
                        <input type="file" name="shop_logo" accept="image/*">
                        @if(!empty($seller['shop_logo']))
                        <img src="{{ asset('storage/'.$seller['shop_logo']) }}" style="height:50px;border-radius:8px;margin-top:6px">
                        @endif
                    </div>
                    <div class="form-group">
                        <label>Banner de la tienda</label>
                        <input type="file" name="shop_banner" accept="image/*">
                    </div>
                </div>

                <div style="border-top:1px solid var(--border);margin:24px 0;padding-top:24px">
                    <div class="card-title" style="margin-bottom:16px">Datos de pago</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Método de pago preferido</label>
                            <select name="payout_method">
                                <option value="bank_transfer" {{ ($seller['payout_method']??'')==='bank_transfer'?'selected':'' }}>Transferencia bancaria</option>
                                <option value="paypal" {{ ($seller['payout_method']??'')==='paypal'?'selected':'' }}>PayPal</option>
                                <option value="manual" {{ ($seller['payout_method']??'')==='manual'?'selected':'' }}>Manual</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Cuenta / detalle de pago</label>
                            <input type="text" name="payout_detail_value" value="{{ ($seller['payout_details']['account'] ?? '') }}" placeholder="IBAN o correo PayPal">
                        </div>
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px">
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Info de cuenta --}}
    <div class="card" style="margin-top:20px">
        <div class="card-header"><span class="card-title">Estado de cuenta</span></div>
        <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px;font-size:14px">
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--muted)">Estado</span>
                    @php $s=$seller['status']??'pending'; $c=['approved'=>'green','pending'=>'yellow','suspended'=>'red'][$s]??'gray'; @endphp
                    <span class="badge badge-{{ $c }}">{{ ['approved'=>'Aprobado','pending'=>'Pendiente','suspended'=>'Suspendido'][$s]??$s }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--muted)">URL de tu tienda</span>
                    <span style="color:var(--accent)">/marketplace/tienda/{{ $seller['shop_slug']??'' }}</span>
                </div>
                <div style="display:flex;justify-content:space-between">
                    <span style="color:var(--muted)">Comisión aplicada</span>
                    <strong>{{ $seller['commission_rate'] ?? config('marketplace.default_commission') }}%</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
