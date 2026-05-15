@extends('marketplace::layouts.app')
@section('title','Detalle del Pedido')
@section('page-title','Pedido #{{ $order["order_id"] ?? "" }}')
@section('topbar-actions')
    <a href="{{ route('marketplace.orders.index') }}" class="btn btn-ghost">← Volver</a>
@endsection

@section('content')
@php
    $colors=['pending'=>'yellow','processing'=>'blue','shipped'=>'blue','completed'=>'green','cancelled'=>'red'];
    $labels=['pending'=>'Pendiente','processing'=>'En proceso','shipped'=>'Enviado','completed'=>'Completado','cancelled'=>'Cancelado'];
    $c=$colors[$order['status']]??'gray';
@endphp

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start">
    <div>
        {{-- Resumen financiero --}}
        <div class="card" style="margin-bottom:20px">
            <div class="card-header">
                <span class="card-title">Resumen financiero</span>
                <span class="badge badge-{{ $c }}">{{ $labels[$order['status']]??$order['status'] }}</span>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;text-align:center">
                    <div>
                        <div style="font-size:12px;color:var(--muted);margin-bottom:6px">Total vendedor</div>
                        <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800">${{ number_format($order['seller_total'],2) }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--muted);margin-bottom:6px">Comisión plataforma</div>
                        <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--red)">-${{ number_format($order['commission_amount'],2) }}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--muted);margin-bottom:6px">Tu ganancia</div>
                        <div style="font-family:'Syne',sans-serif;font-size:22px;font-weight:800;color:var(--green)">${{ number_format($order['payout_amount'],2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Items del pedido --}}
        @if(isset($order['order']['items']) && count($order['order']['items']))
        <div class="card">
            <div class="card-header"><span class="card-title">Productos del pedido</span></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($order['order']['items'] as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['qty_ordered'] }}</td>
                            <td>${{ number_format($item['price'],2) }}</td>
                            <td>${{ number_format($item['total'],2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- Cambiar estado --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Actualizar estado</span></div>
        <div class="card-body">
            @if(!in_array($order['status'],['completed','cancelled','refunded']))
            <form method="POST" action="{{ route('marketplace.orders.status', $order['id']) }}">
                @csrf @method('PUT')
                <div class="form-group" style="margin-bottom:16px">
                    <label>Nuevo estado</label>
                    <select name="status">
                        @if($order['status']==='pending')
                            <option value="processing">En proceso</option>
                        @endif
                        @if(in_array($order['status'],['pending','processing']))
                            <option value="shipped">Enviado</option>
                        @endif
                        @if(in_array($order['status'],['pending','processing','shipped']))
                            <option value="completed">Completado</option>
                        @endif
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">Actualizar estado</button>
            </form>
            @else
            <p style="color:var(--muted);font-size:13px;text-align:center">Este pedido está en estado final y no puede modificarse.</p>
            @endif

            <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border)">
                <div style="font-size:12px;color:var(--muted);margin-bottom:8px">Información</div>
                <div style="font-size:13px;display:flex;flex-direction:column;gap:6px">
                    <span>Pedido: <strong>#{{ $order['order_id'] }}</strong></span>
                    <span>Fecha: <strong>{{ \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y H:i') }}</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
