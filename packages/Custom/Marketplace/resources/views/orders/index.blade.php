@extends('marketplace::layouts.app')
@section('title','Mis Pedidos')
@section('page-title','Mis Pedidos')

@section('content')
{{-- Filtro de estado --}}
<div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap">
    @foreach([''=>'Todos','pending'=>'Pendientes','processing'=>'En proceso','shipped'=>'Enviados','completed'=>'Completados','cancelled'=>'Cancelados'] as $val=>$label)
    <a href="?status={{ $val }}" class="btn btn-ghost btn-sm {{ request('status')===$val ? 'btn-primary' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="card">
    <div class="table-wrap">
        @if(isset($orders['data']) && count($orders['data']))
        <table>
            <thead>
                <tr>
                    <th># Pedido</th>
                    <th>Total</th>
                    <th>Comisión</th>
                    <th>Neto</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders['data'] as $order)
                @php
                    $colors=['pending'=>'yellow','processing'=>'blue','shipped'=>'blue','completed'=>'green','cancelled'=>'red','refunded'=>'gray'];
                    $labels=['pending'=>'Pendiente','processing'=>'En proceso','shipped'=>'Enviado','completed'=>'Completado','cancelled'=>'Cancelado','refunded'=>'Reembolsado'];
                    $c=$colors[$order['status']]??'gray';
                @endphp
                <tr>
                    <td><strong>#{{ $order['order_id'] }}</strong></td>
                    <td>${{ number_format($order['seller_total'],2) }}</td>
                    <td style="color:var(--red)">-${{ number_format($order['commission_amount'],2) }}</td>
                    <td style="color:var(--green)">${{ number_format($order['payout_amount'],2) }}</td>
                    <td><span class="badge badge-{{ $c }}">{{ $labels[$order['status']]??$order['status'] }}</span></td>
                    <td style="color:var(--muted);font-size:13px">{{ \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y') }}</td>
                    <td><a href="{{ route('marketplace.orders.show', $order['id']) }}" class="btn btn-ghost btn-sm">Detalle</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if(($orders['last_page']??1)>1)
        <div style="padding:16px 24px;display:flex;gap:8px;justify-content:flex-end">
            @for($i=1;$i<=$orders['last_page'];$i++)
            <a href="?page={{ $i }}&status={{ request('status') }}" class="btn btn-ghost btn-sm {{ $orders['current_page']==$i?'btn-primary':'' }}">{{ $i }}</a>
            @endfor
        </div>
        @endif
        @else
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
            <h3>Sin pedidos</h3>
            <p>Aquí aparecerán los pedidos de tus clientes.</p>
        </div>
        @endif
    </div>
</div>
@endsection
