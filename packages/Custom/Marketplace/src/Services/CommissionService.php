<?php

namespace Custom\Marketplace\Services;

use Custom\Marketplace\Models\Seller;
use Custom\Marketplace\Models\SellerOrder;
use Custom\Marketplace\Repositories\CommissionRepository;
use Custom\Marketplace\Repositories\SellerOrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Webkul\Sales\Models\Order;

class CommissionService
{
    public function __construct(
        protected CommissionRepository $commissionRepo,
        protected SellerOrderRepository $sellerOrderRepo,
    ) {}

    /**
     * Procesa una orden de Bagisto y genera los registros de vendedor+comisión.
     * Se llama desde un Observer o Job cuando se confirma un pedido.
     */
    public function processOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                // Buscar si el producto pertenece a un vendedor
                $sellerProduct = \Custom\Marketplace\Models\SellerProduct::where('product_id', $item->product_id)
                    ->where('status', 'approved')
                    ->with('seller')
                    ->first();

                if (!$sellerProduct || !$sellerProduct->seller->isApproved()) {
                    continue;
                }

                $seller           = $sellerProduct->seller;
                $grossAmount      = (float) ($item->total ?? $item->price * $item->qty_ordered);
                $commissionRate   = $seller->getEffectiveCommissionRate();
                $commissionAmount = round($grossAmount * $commissionRate / 100, 2);
                $netAmount        = round($grossAmount - $commissionAmount, 2);

                // Crear registro en seller_orders
                $sellerOrder = $this->sellerOrderRepo->create([
                    'seller_id'         => $seller->id,
                    'order_id'          => $order->id,
                    'seller_total'      => $grossAmount,
                    'commission_amount' => $commissionAmount,
                    'payout_amount'     => $netAmount,
                    'status'            => 'pending',
                ]);

                // Crear registro de comisión
                $this->commissionRepo->create([
                    'seller_id'         => $seller->id,
                    'seller_order_id'   => $sellerOrder->id,
                    'type'              => 'sale',
                    'gross_amount'      => $grossAmount,
                    'commission_rate'   => $commissionRate,
                    'commission_amount' => $commissionAmount,
                    'net_amount'        => $netAmount,
                    'status'            => 'pending',
                ]);

                // Actualizar totales del vendedor
                $seller->increment('total_orders');
                $seller->increment('total_revenue', $grossAmount);
                $seller->increment('pending_payout', $netAmount);
            }
        });
    }

    /**
     * Valida y crea una solicitud de retiro.
     */
    public function requestWithdrawal(Seller $seller, array $data): array
    {
        $minimumPayout = config('marketplace.minimum_payout', 50);

        if ($seller->pending_payout < $minimumPayout) {
            return [
                'success' => false,
                'message' => "El saldo pendiente ({$seller->pending_payout}) es menor al mínimo requerido ({$minimumPayout}).",
            ];
        }

        if ($data['amount'] > $seller->pending_payout) {
            return [
                'success' => false,
                'message' => 'El monto solicitado supera tu saldo disponible.',
            ];
        }

        $withdrawal = $this->commissionRepo->createWithdrawal($seller->id, $data);

        // Descontar del saldo pendiente
        $seller->decrement('pending_payout', $data['amount']);

        return [
            'success'    => true,
            'withdrawal' => $withdrawal,
            'message'    => 'Solicitud de retiro registrada correctamente.',
        ];
    }

    /**
     * Cancela comisiones de una orden cancelada.
     */
    public function cancelOrderCommissions(int $orderId): void
    {
        $sellerOrders = SellerOrder::where('order_id', $orderId)->get();

        foreach ($sellerOrders as $so) {
            $so->update(['status' => 'cancelled']);

            if ($so->commission) {
                $so->commission->update(['status' => 'cancelled']);
            }

            // Revertir saldo pendiente
            Seller::where('id', $so->seller_id)
                  ->decrement('pending_payout', $so->payout_amount);
        }
    }
}
