@extends('marketplace::layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card" style="--c:#6c63ff">
        <div class="stat-label">Ventas totales</div>
        <div class="stat-value">${{ number_format($financials['total_gross'] ?? 0, 2) }}</div>
        <div class="stat-sub">Ingresos brutos</div>
    </div>
    <div class="stat-card" style="--c:#2ecc71">
        <div class="stat-label">Ganancias netas</div>
        <div class="stat-value">${{ number_format($financials['total_net'] ?? 0, 2) }}</div>
        <div class="stat-sub">Después de comisiones</div>
    </div>
    <div class="stat-card" style="--c:#f1c40f">
        <div class="stat-label">Saldo pendiente</div>
        <div class="stat-value">${{ number_format($financials['pending_payout'] ?? 0, 2) }}</div>
        <div class="stat-sub">Por cobrar</div>
    </div>
    <div class="stat-card" style="--c:#e74c3c">
        <div class="stat-label">Comisiones pagadas</div>
        <div class="stat-value">${{ number_format($financials['total_commission'] ?? 0, 2) }}</div>
        <div class="stat-sub">Plataforma</div>
    </div>
    <div class="stat-card" style="--c:#3498db">
        <div class="stat-label">Productos</div>
        <div class="stat-value">{{ $seller['total_products'] ?? 0 }}</div>
        <div class="stat-sub">En tu tienda</div>
    </div>
    <div class="stat-card" style="--c:#9b59b6">
        <div class="stat-label">Pedidos totales</div>
        <div class="stat-value">{{ $seller['total_orders'] ?? 0 }}</div>
        <div class="stat-sub">Desde el inicio</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Pedidos recientes</span>
        <a href="{{ route('marketplace.orders.index') }}" class="btn btn-ghost btn-sm">Ver todos</a>
    </div>
    <div class="table-wrap">
        @if(isset($recent_orders['data']) && count($recent_orders['data']))
        <table>
            <thead>
                <tr>
                    <th># Pedido</th>
                    <th>Total vendedor</th>
                    <th>Comisión</th>
                    <th>Neto</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_orders['data'] as $order)
                <tr>
                    <td><strong>#{{ $order['order_id'] }}</strong></td>
                    <td>${{ number_format($order['seller_total'], 2) }}</td>
                    <td style="color:var(--red)">${{ number_format($order['commission_amount'], 2) }}</td>
                    <td style="color:var(--green)">${{ number_format($order['payout_amount'], 2) }}</td>
                    <td>
                        @php
                            $colors = ['pending'=>'yellow','processing'=>'blue','shipped'=>'blue','completed'=>'green','cancelled'=>'red'];
                            $c = $colors[$order['status']] ?? 'gray';
                        @endphp
                        <span class="badge badge-{{ $c }}">{{ ucfirst($order['status']) }}</span>
                    </td>
                    <td><a href="{{ route('marketplace.orders.show', $order['id']) }}" class="btn btn-ghost btn-sm">Ver</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            <h3>Sin pedidos aún</h3>
            <p>Cuando recibas pedidos aparecerán aquí.</p>
        </div>
        @endif
    </div>
</div>
@endsection
