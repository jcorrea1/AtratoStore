<?php

namespace Custom\Marketplace\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class MarketplaceWebController extends Controller
{
    private function apiUrl(string $path): string
    {
        return config('app.url') . '/api/v1/marketplace/' . ltrim($path, '/');
    }

    private function token(): ?string
    {
        return Session::get('marketplace_token');
    }

    private function apiGet(string $path, array $query = []): array
    {
        $response = Http::withToken($this->token())
            ->get($this->apiUrl($path), $query);
        return $response->json() ?? [];
    }

    private function apiPost(string $path, array $data = []): \Illuminate\Http\Client\Response
    {
        return Http::withToken($this->token())
            ->post($this->apiUrl($path), $data);
    }

    private function apiPut(string $path, array $data = []): \Illuminate\Http\Client\Response
    {
        return Http::withToken($this->token())
            ->put($this->apiUrl($path), $data);
    }

    private function apiDelete(string $path): \Illuminate\Http\Client\Response
    {
        return Http::withToken($this->token())
            ->delete($this->apiUrl($path));
    }

    // ─── AUTH ─────────────────────────────────────────────────────

    public function showLogin()
    {
        if ($this->token()) return redirect()->route('marketplace.dashboard');
        return view('marketplace::auth.login');
    }

    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);

        $response = Http::post($this->apiUrl('sellers/login'), $request->only('email','password'));

        if ($response->successful()) {
            $data = $response->json();
            Session::put('marketplace_token', $data['token']);
            Session::put('marketplace_customer', $data['customer']);

            // Obtener datos del seller
            $seller = Http::withToken($data['token'])
                ->get($this->apiUrl('seller/profile'))
                ->json();

            Session::put('marketplace_seller', $seller);
            Session::put('seller_shop_name', $seller['shop_name'] ?? 'Mi Tienda');

            return redirect()->route('marketplace.dashboard');
        }

        return back()->with('error', $response->json('message', 'Credenciales incorrectas.'));
    }

    public function showRegister()
    {
        if ($this->token()) return redirect()->route('marketplace.dashboard');
        return view('marketplace::auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name'            => 'required|string',
            'last_name'             => 'required|string',
            'email'                 => 'required|email',
            'password'              => 'required|min:8|confirmed',
            'shop_name'             => 'required|string',
        ]);

        $response = Http::post($this->apiUrl('sellers/register'), $request->all());

        if ($response->successful()) {
            $data = $response->json();
            Session::put('marketplace_token', $data['token']);
            Session::put('marketplace_seller', $data['seller']);
            Session::put('seller_shop_name', $data['seller']['shop_name'] ?? 'Mi Tienda');

            return redirect()->route('marketplace.dashboard')
                ->with('success', $data['message']);
        }

        $errors = $response->json('errors', []);
        $msg    = $response->json('message', 'Error en el registro.');
        if ($errors) {
            return back()->withErrors($errors)->withInput();
        }
        return back()->with('error', $msg)->withInput();
    }

    public function logout(Request $request)
    {
        $this->apiPost('seller/logout');
        Session::forget(['marketplace_token','marketplace_seller','marketplace_customer','seller_shop_name']);
        return redirect()->route('marketplace.login');
    }

    // ─── DASHBOARD ────────────────────────────────────────────────

    public function dashboard()
    {
        $data = $this->apiGet('seller/dashboard');
        return view('marketplace::dashboard.index', $data);
    }

    // ─── PRODUCTS ─────────────────────────────────────────────────

    public function productsIndex(Request $request)
    {
        $products = $this->apiGet('seller/products', $request->only('status','page'));
        return view('marketplace::products.index', compact('products'));
    }

    public function productsCreate()
    {
        return view('marketplace::products.form');
    }

    public function productsStore(Request $request)
    {
        $request->validate([
            'product_id'   => 'required|integer',
            'seller_price' => 'nullable|numeric',
            'seller_stock' => 'nullable|integer',
        ]);

        $response = $this->apiPost('seller/products', $request->only('product_id','seller_price','seller_stock'));

        if ($response->successful()) {
            return redirect()->route('marketplace.products.index')
                ->with('success', 'Producto enviado para revisión.');
        }

        return back()->with('error', $response->json('message','Error al agregar producto.'))->withInput();
    }

    public function productsEdit(int $id)
    {
        $product = $this->apiGet("seller/products/{$id}");
        return view('marketplace::products.form', compact('product'));
    }

    public function productsUpdate(Request $request, int $id)
    {
        $response = $this->apiPut("seller/products/{$id}", $request->only('seller_price','seller_stock'));

        if ($response->successful()) {
            return redirect()->route('marketplace.products.index')
                ->with('success', 'Producto actualizado.');
        }

        return back()->with('error', $response->json('message','Error al actualizar.'));
    }

    public function productsDestroy(int $id)
    {
        $this->apiDelete("seller/products/{$id}");
        return redirect()->route('marketplace.products.index')
            ->with('success', 'Producto eliminado.');
    }

    // ─── ORDERS ───────────────────────────────────────────────────

    public function ordersIndex(Request $request)
    {
        $orders = $this->apiGet('seller/orders', $request->only('status','page'));
        return view('marketplace::orders.index', compact('orders'));
    }

    public function ordersShow(int $id)
    {
        $order = $this->apiGet("seller/orders/{$id}");
        return view('marketplace::orders.show', compact('order'));
    }

    public function ordersUpdateStatus(Request $request, int $id)
    {
        $request->validate(['status'=>'required|in:processing,shipped,completed']);

        $response = $this->apiPut("seller/orders/{$id}/status", $request->only('status'));

        return redirect()->route('marketplace.orders.show', $id)
            ->with($response->successful() ? 'success' : 'error',
                   $response->json('message', 'Operación completada.'));
    }

    // ─── COMMISSIONS ──────────────────────────────────────────────

    public function commissionsIndex(Request $request)
    {
        $commissions = $this->apiGet('seller/commissions', $request->only('status','page'));
        $summary     = $this->apiGet('seller/commissions/summary');
        return view('marketplace::commissions.index', compact('commissions','summary'));
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount'        => 'required|numeric|min:1',
            'payout_method' => 'required',
        ]);

        $data = $request->only('amount','payout_method');
        if ($request->filled('payout_detail_value')) {
            $data['payout_details'] = ['account' => $request->payout_detail_value];
        }

        $response = $this->apiPost('seller/commissions/withdraw', $data);

        return redirect()->route('marketplace.commissions.index')
            ->with($response->successful() ? 'success' : 'error',
                   $response->json('message', 'Error al procesar la solicitud.'));
    }

    // ─── PROFILE ──────────────────────────────────────────────────

    public function profile()
    {
        $seller = $this->apiGet('seller/profile');
        return view('marketplace::dashboard.profile', compact('seller'));
    }

    public function profileUpdate(Request $request)
    {
        $data = $request->only([
            'shop_name','shop_description','phone','address','city','country','payout_method'
        ]);

        if ($request->filled('payout_detail_value')) {
            $data['payout_details'] = ['account' => $request->payout_detail_value];
        }

        $response = $this->apiPut('seller/profile', $data);

        if ($response->successful()) {
            $seller = $response->json('seller', []);
            Session::put('seller_shop_name', $seller['shop_name'] ?? Session::get('seller_shop_name'));
            return redirect()->route('marketplace.profile')->with('success', 'Perfil actualizado correctamente.');
        }

        return back()->with('error', $response->json('message', 'Error al actualizar el perfil.'));
    }
}
