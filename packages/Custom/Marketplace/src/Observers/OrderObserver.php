<?php

namespace Custom\Marketplace\Observers;

use Custom\Marketplace\Services\CommissionService;
use Webkul\Sales\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function __construct(protected CommissionService $commissionService) {}

    /**
     * Se ejecuta cuando un pedido cambia de estado.
     */
    public function updated(Order $order): void
    {
        // Procesar comisiones cuando el pedido pasa a "processing"
        if ($order->isDirty('status') && $order->status === 'processing') {
            try {
                $this->commissionService->processOrder($order);
            } catch (\Throwable $e) {
                Log::error('[Marketplace] Error procesando comisiones', [
                    'order_id' => $order->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

        // Cancelar comisiones si el pedido se cancela
        if ($order->isDirty('status') && $order->status === 'cancelled') {
            try {
                $this->commissionService->cancelOrderCommissions($order->id);
            } catch (\Throwable $e) {
                Log::error('[Marketplace] Error cancelando comisiones', [
                    'order_id' => $order->id,
                    'error'    => $e->getMessage(),
                ]);
            }
        }
    }
}
