@extends('marketplace::layouts.app')
@section('title', isset($product) ? 'Editar Producto' : 'Agregar Producto')
@section('page-title', isset($product) ? 'Editar Producto' : 'Agregar Producto')

@section('content')
<div style="max-width:640px">
    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ isset($product) ? 'Editar producto' : 'Vincular producto a tu tienda' }}</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ isset($product) ? route('marketplace.products.update', $product['id']) : route('marketplace.products.store') }}">
                @csrf
                @if(isset($product)) @method('PUT') @endif

                <div class="form-grid">
                    @if(!isset($product))
                    <div class="form-group full">
                        <label>ID del Producto de Bagisto</label>
                        <input type="number" name="product_id" value="{{ old('product_id') }}" placeholder="Ej: 12" required>
                        <span style="font-size:12px;color:var(--muted)">Encuentra el ID en el panel de administración de Bagisto → Catálogo → Productos.</span>
                    </div>
                    @endif

                    <div class="form-group">
                        <label>Tu precio de venta ($)</label>
                        <input type="number" step="0.01" name="seller_price" value="{{ old('seller_price', $product['seller_price'] ?? '') }}" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label>Stock disponible</label>
                        <input type="number" name="seller_stock" value="{{ old('seller_stock', $product['seller_stock'] ?? 0) }}" placeholder="0" min="0">
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:24px">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($product) ? 'Guardar cambios' : 'Enviar para revisión' }}
                    </button>
                    <a href="{{ route('marketplace.products.index') }}" class="btn btn-ghost">Cancelar</a>
                </div>

                @if(!isset($product))
                <p style="font-size:12px;color:var(--muted);margin-top:14px">
                    ⚠️ El producto quedará en estado "Pendiente" hasta que un administrador lo apruebe.
                </p>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
