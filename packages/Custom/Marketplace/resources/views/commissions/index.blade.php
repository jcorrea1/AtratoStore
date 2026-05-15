@extends('marketplace::layouts.app')
@section('title','Comisiones')
@section('page-title','Comisiones y Pagos')

@section('content')
{{-- Resumen --}}
<div class="stats-grid" style="margin-bottom:28px">
    <div class="stat-card" style="--c:#2ecc71">
        <div class="stat-label">Total ganado</div>
        <div class="stat-value">${{ number_format($summary['total_net']??0,2) }}</div>
        <div class="stat-sub">Neto acumulado</div>
    </div>
    <div class="stat-card" style="--c:#f1c40f">
        <div class="stat-label">Pendiente de cobro</div>
        <div class="stat-value">${{ number_format($summary['pending_payout']??0,2) }}</div>
        <div class="stat-sub">Disponible para retirar</div>
    </div>
    <div class="stat-card" style="--c:#6c63ff">
        <div class="stat-label">Ya cobrado</div>
        <div class="stat-value">${{ number_format($summary['total_paid']??0,2) }}</div>
        <div class="stat-sub">Pagos recibidos</div>
    </div>
    <div class="stat-card" style="--c:#e74c3c">
        <div class="stat-label">Comisiones plataforma</div>
        <div class="stat-value">${{ number_format($summary['total_commission']??0,2) }}</div>
        <div class="stat-sub">Total retenido</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start">
    {{-- Historial --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Historial de comisiones</span></div>
        <div class="table-wrap">
            @if(isset($commissions['data']) && count($commissions['data']))
            <table>
                <thead><tr><th>Fecha</th><th>Venta bruta</th><th>Comisión %</th><th>Comisión $</th><th>Tu ganancia</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach($commissions['data'] as $c)
                    @php
                        $sc=['pending'=>'yellow','approved'=>'blue','paid'=>'green','cancelled'=>'red'][$c['status']]??'gray';
                        $sl=['pending'=>'Pendiente','approved'=>'Aprobada','paid'=>'Pagada','cancelled'=>'Cancelada'];
                    @endphp
                    <tr>
                        <td style="font-size:13px;color:var(--muted)">{{ \Carbon\Carbon::parse($c['created_at'])->format('d/m/Y') }}</td>
                        <td>${{ number_format($c['gross_amount'],2) }}</td>
                        <td>{{ $c['commission_rate'] }}%</td>
                        <td style="color:var(--red)">-${{ number_format($c['commission_amount'],2) }}</td>
                        <td style="color:var(--green);font-weight:600">${{ number_format($c['net_amount'],2) }}</td>
                        <td><span class="badge badge-{{ $sc }}">{{ $sl[$c['status']]??$c['status'] }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 100 7h5a3.5 3.5 0 110 7H6"/></svg>
                <h3>Sin comisiones aún</h3>
                <p>Se registrarán cuando recibas pedidos.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Solicitar retiro --}}
    <div class="card">
        <div class="card-header"><span class="card-title">Solicitar retiro</span></div>
        <div class="card-body">
            <div style="background:var(--bg3);border-radius:8px;padding:14px;margin-bottom:20px;text-align:center">
                <div style="font-size:12px;color:var(--muted);margin-bottom:4px">Saldo disponible</div>
                <div style="font-family:'Syne',sans-serif;font-size:26px;font-weight:800;color:var(--green)">${{ number_format($summary['pending_payout']??0,2) }}</div>
            </div>

            @if(($summary['pending_payout']??0) >= config('marketplace.minimum_payout',50))
            <form method="POST" action="{{ route('marketplace.commissions.withdraw') }}">
                @csrf
                <div class="form-group" style="margin-bottom:14px">
                    <label>Monto a retirar ($)</label>
                    <input type="number" step="0.01" name="amount" max="{{ $summary['pending_payout']??0 }}" placeholder="0.00" required>
                </div>
                <div class="form-group" style="margin-bottom:14px">
                    <label>Método de pago</label>
                    <select name="payout_method">
                        <option value="bank_transfer">Transferencia bancaria</option>
                        <option value="paypal">PayPal</option>
                        <option value="manual">Manual (acordar con admin)</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:20px">
                    <label>Detalle / cuenta</label>
                    <input type="text" name="payout_detail" placeholder="Ej: IBAN o correo PayPal">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%">Solicitar retiro</button>
            </form>
            @else
            <div style="text-align:center;color:var(--muted);font-size:13px;padding:10px 0">
                <p>Necesitas al menos <strong style="color:var(--text)">${{ config('marketplace.minimum_payout',50) }}</strong> para solicitar un retiro.</p>
                <p style="margin-top:8px">Te faltan <strong style="color:var(--yellow)">${{ number_format(max(0, config('marketplace.minimum_payout',50)-($summary['pending_payout']??0)),2) }}</strong></p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
