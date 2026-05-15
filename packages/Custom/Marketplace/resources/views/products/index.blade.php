@extends('marketplace::layouts.app')
@section('title','Mis Productos')
@section('page-title','Mis Productos')
@section('topbar-actions')
    <a href="{{ route('marketplace.products.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Agregar producto
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Catálogo de tu tienda</span>
        <span style="font-size:13px;color:var(--muted)">{{ $products['total'] ?? 0 }} productos</span>
    </div>
    <div class="table-wrap">
        @if(isset($products['data']) && count($products['data']))
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products['data'] as $sp)
                <tr>
                    <td>
                        <strong>{{ $sp['product']['translations'][0]['name'] ?? 'Sin nombre' }}</strong>
                        <div style="font-size:12px;color:var(--muted)">ID: {{ $sp['product_id'] }}</div>
                    </td>
                    <td>${{ number_format($sp['seller_price'] ?? 0, 2) }}</td>
                    <td>{{ $sp['seller_stock'] ?? 0 }}</td>
                    <td>
                        @php $s=$sp['status']; $c=['pending'=>'yellow','approved'=>'green','rejected'=>'red'][$s]??'gray'; @endphp
                        <span class="badge badge-{{ $c }}">{{ ['pending'=>'Pendiente','approved'=>'Aprobado','rejected'=>'Rechazado'][$s]??$s }}</span>
                    </td>
                    <td style="display:flex;gap:8px">
                        <a href="{{ route('marketplace.products.edit', $sp['id']) }}" class="btn btn-ghost btn-sm">Editar</a>
                        <form method="POST" action="{{ route('marketplace.products.destroy', $sp['id']) }}" onsubmit="return confirm('¿Eliminar este producto?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{-- Paginación --}}
        @if(($products['last_page'] ?? 1) > 1)
        <div style="padding:16px 24px;display:flex;gap:8px;justify-content:flex-end">
            @for($i=1; $i <= $products['last_page']; $i++)
            <a href="?page={{ $i }}" class="btn btn-ghost btn-sm {{ $products['current_page']==$i ? 'btn-primary' : '' }}">{{ $i }}</a>
            @endfor
        </div>
        @endif
        @else
        <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
            <h3>Sin productos aún</h3>
            <p>Agrega tu primer producto para empezar a vender.</p>
            <br>
            <a href="{{ route('marketplace.products.create') }}" class="btn btn-primary">Agregar producto</a>
        </div>
        @endif
    </div>
</div>
@endsection
