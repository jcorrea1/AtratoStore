<?php

namespace Custom\Marketplace\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Custom\Marketplace\Services\SellerService;
use Custom\Marketplace\Http\Requests\RegisterSellerRequest;
use Webkul\Customer\Repositories\CustomerRepository;

class AuthController extends Controller
{
    public function __construct(
        protected SellerService $sellerService,
        protected CustomerRepository $customerRepo,
    ) {}

    /**
     * POST /api/v1/marketplace/sellers/register
     * Registra un nuevo vendedor. Si el customer no existe, lo crea.
     */
    public function register(RegisterSellerRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Buscar o crear customer en Bagisto
        $customer = $this->customerRepo->findOneByField('email', $data['email']);

        if (!$customer) {
            $customer = $this->customerRepo->create([
                'first_name' => $data['first_name'],
                'last_name'  => $data['last_name'],
                'email'      => $data['email'],
                'password'   => Hash::make($data['password']),
                'status'     => 1,
                'channel_id' => core()->getCurrentChannel()->id,
                'customer_group_id' => \Webkul\Customer\Models\CustomerGroup::where('code', 'general')->value('id'),
            ]);
        }

        $seller = $this->sellerService->register($customer->id, [
            'shop_name'        => $data['shop_name'],
            'shop_description' => $data['shop_description'] ?? null,
            'phone'            => $data['phone'] ?? null,
        ]);

        $token = $customer->createToken('marketplace-token')->plainTextToken;

        return response()->json([
            'message'  => config('marketplace.auto_approve_sellers')
                ? 'Cuenta de vendedor creada exitosamente.'
                : 'Registro exitoso. Tu cuenta está pendiente de aprobación.',
            'seller'   => $seller,
            'token'    => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * POST /api/v1/marketplace/sellers/login
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $customer = $this->customerRepo->findOneByField('email', $request->email);

        if (!$customer || !Hash::check($request->password, $customer->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales son incorrectas.'],
            ]);
        }

        $token = $customer->createToken('marketplace-token')->plainTextToken;

        return response()->json([
            'message'    => 'Sesión iniciada.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'customer'   => [
                'id'         => $customer->id,
                'name'       => $customer->name,
                'email'      => $customer->email,
            ],
        ]);
    }

    /**
     * POST /api/v1/marketplace/seller/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
