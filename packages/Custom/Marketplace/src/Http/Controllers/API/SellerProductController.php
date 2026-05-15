<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Custom\Marketplace\Models\SellerProduct;
use Webkul\Product\Repositories\ProductRepository;

class SellerProductController extends Controller
{
    public function __construct(protected ProductRepository $productRepo) {}

    /** GET /api/v1/marketplace/seller/products */
    public function index(Request $request): JsonResponse
    {
        $seller   = $request->attributes->get('seller');
        $products = SellerProduct::where('seller_id', $seller->id)
            ->with('product.translations')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->paginate($request->get('per_page', 15));

        return response()->json($products);
    }

    /** GET /api/v1/marketplace/seller/products/{id} */
    public function show(Request $request, int $id): JsonResponse
    {
        $seller        = $request->attributes->get('seller');
        $sellerProduct = SellerProduct::where('seller_id', $seller->id)
            ->where('id', $id)
            ->with('product')
            ->first();

        if (!$sellerProduct) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json($sellerProduct);
    }

    /**
     * POST /api/v1/marketplace/seller/products
     * Vincula un producto de Bagisto al vendedor.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id'   => 'required|integer|exists:products,id',
            'seller_price' => 'nullable|numeric|min:0',
            'seller_stock' => 'nullable|integer|min:0',
        ]);

        $seller = $request->attributes->get('seller');

        // Verificar que no exista ya
        $exists = SellerProduct::where('seller_id', $seller->id)
            ->where('product_id', $request->product_id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Este producto ya está vinculado a tu tienda.'], 422);
        }

        $sellerProduct = SellerProduct::create([
            'seller_id'    => $seller->id,
            'product_id'   => $request->product_id,
            'seller_price' => $request->seller_price,
            'seller_stock' => $request->seller_stock ?? 0,
            'status'       => 'pending',
        ]);

        $seller->increment('total_products');

        return response()->json([
            'message' => 'Producto enviado para revisión.',
            'product' => $sellerProduct->load('product'),
        ], 201);
    }

    /** PUT /api/v1/marketplace/seller/products/{id} */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'seller_price' => 'nullable|numeric|min:0',
            'seller_stock' => 'nullable|integer|min:0',
        ]);

        $seller        = $request->attributes->get('seller');
        $sellerProduct = SellerProduct::where('seller_id', $seller->id)
            ->where('id', $id)
            ->first();

        if (!$sellerProduct) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        $sellerProduct->update($request->only('seller_price', 'seller_stock'));

        return response()->json([
            'message' => 'Producto actualizado.',
            'product' => $sellerProduct,
        ]);
    }

    /** DELETE /api/v1/marketplace/seller/products/{id} */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $seller        = $request->attributes->get('seller');
        $sellerProduct = SellerProduct::where('seller_id', $seller->id)
            ->where('id', $id)
            ->first();

        if (!$sellerProduct) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        $sellerProduct->delete();
        $seller->decrement('total_products');

        return response()->json(['message' => 'Producto eliminado de tu tienda.']);
    }
}
