<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Company;
use App\Models\CompanyProduct;
use App\Models\DeliverySetting;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Services\WalletPinRateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private WalletPinRateLimiter $walletPinRateLimiter)
    {
    }

    public function index()
    {
        $items = CartItem::with('product.company')
            ->where('user_id', auth()->id())
            ->get();

        $total = $items->sum(fn (CartItem $item) => $item->unit_price * $item->quantity);
        $deliveryEstimate = $this->estimateCartDelivery($items);

        return view('cart.index', [
            'items' => $items,
            'total' => $total,
            'deliveryEstimate' => $deliveryEstimate,
        ]);
    }

    public function estimateCartDeliveryTotal(Request $request)
    {
        $validated = $request->validate([
            'delivery_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $items = CartItem::with('product.company')
            ->where('user_id', $request->user()->id)
            ->get();

        $productsTotal = (float) $items->sum(fn (CartItem $item) => $item->unit_price * $item->quantity);

        if ($items->isEmpty()) {
            return response()->json([
                'fee' => 0,
                'products_total' => 0,
                'total_with_delivery' => 0,
            ]);
        }

        $lat = $validated['delivery_latitude'] ?? $request->user()->latitude;
        $lng = $validated['delivery_longitude'] ?? $request->user()->longitude;

        if ($lat === null || $lng === null) {
            return response()->json([
                'message' => 'Nao foi possivel obter localizacao para calcular entrega.',
            ], 422);
        }

        $estimate = $this->estimateCartDeliveryForCoordinates($items, (float) $lat, (float) $lng);
        if ($estimate === null) {
            return response()->json([
                'message' => 'Nao foi possivel calcular a entrega para o carrinho.',
            ], 422);
        }

        return response()->json([
            'fee' => (float) $estimate,
            'products_total' => $productsTotal,
            'total_with_delivery' => $productsTotal + (float) $estimate,
            'fee_text' => number_format((float) $estimate, 2, ',', '.'),
        ]);
    }

    public function add(Request $request, CompanyProduct $product)
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        $item = CartItem::where('user_id', $request->user()->id)
            ->where('company_product_id', $product->id)
            ->first();

        if ($item) {
            $item->update([
                'quantity' => $item->quantity + $quantity,
                'unit_price' => $product->price,
            ]);
        } else {
            $item = CartItem::create([
                'user_id' => $request->user()->id,
                'company_product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
            ]);
        }

        if ($request->expectsJson()) {
            $count = CartItem::where('user_id', $request->user()->id)->sum('quantity');
            $total = (float) CartItem::query()
                ->where('user_id', $request->user()->id)
                ->selectRaw('COALESCE(SUM(unit_price * quantity), 0) as total')
                ->value('total');

            return response()->json([
                'ok' => true,
                'count' => (int) $count,
                'item' => [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'total' => (float) ($item->unit_price * $item->quantity),
                ],
                'cart_total' => (float) $total,
            ]);
        }

        return redirect()->back()->with('status', 'Produto adicionado ao carrinho.');
    }

    public function remove(Request $request, CartItem $item)
    {
        if ($item->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($item->quantity > 1) {
            $item->update([
                'quantity' => $item->quantity - 1,
            ]);
        } else {
            $item->delete();
        }

        if ($request->expectsJson()) {
            $count = CartItem::where('user_id', $request->user()->id)->sum('quantity');

            $total = (float) CartItem::query()
                ->where('user_id', $request->user()->id)
                ->selectRaw('COALESCE(SUM(unit_price * quantity), 0) as total')
                ->value('total');

            return response()->json([
                'ok' => true,
                'count' => (int) $count,
                'item' => $item->exists ? [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'total' => (float) ($item->unit_price * $item->quantity),
                ] : null,
                'cart_total' => (float) $total,
            ]);
        }

        return redirect()->back()->with('status', 'Item removido do carrinho.');
    }

    public function buyNow(Request $request, CompanyProduct $product)
    {
        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
            'payment_method' => ['required', 'string', 'in:express,facilita_wallet'],
            'delivery_mode' => ['required', 'string', 'in:pickup,delivery'],
            'delivery_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'delivery_accuracy' => ['nullable', 'numeric', 'min:0'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $productsTotal = $product->price * $quantity;

        $deliveryFee = 0.0;
        $deliveryDistanceKm = null;
        $deliveryLatitude = null;
        $deliveryLongitude = null;
        $deliveryAccuracy = null;

        if ($validated['delivery_mode'] === 'delivery') {
            if (!$product->entrega_disponivel) {
                return redirect()->back()->withErrors(['Este produto nao esta disponivel para entrega.']);
            }

            $setting = $this->resolveActiveDeliverySetting();
            $delivery = $this->calculateDelivery(
                $product->company,
                $validated['delivery_latitude'] ?? null,
                $validated['delivery_longitude'] ?? null,
                (float) ($product->taxa_entrega_base ?? 0),
                false,
                $setting
            );

            $deliveryFee = $delivery['fee'];
            $deliveryDistanceKm = $delivery['distance_km'];
            $deliveryLatitude = $validated['delivery_latitude'];
            $deliveryLongitude = $validated['delivery_longitude'];
            $deliveryAccuracy = $validated['delivery_accuracy'] ?? null;
        }

        $finalTotal = $productsTotal + $deliveryFee;

        $order = Order::create([
            'buyer_user_id' => $request->user()->id,
            'company_id' => $product->company_id,
            'status' => 'pending_payment',
            'payment_method' => $validated['payment_method'],
            'delivery_mode' => $validated['delivery_mode'],
            'total' => $finalTotal,
            'delivery_fee' => $deliveryFee,
            'delivery_distance_km' => $deliveryDistanceKm,
            'delivery_latitude' => $deliveryLatitude,
            'delivery_longitude' => $deliveryLongitude,
            'delivery_accuracy' => $deliveryAccuracy,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'company_product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'total_price' => $productsTotal,
        ]);

        if ($validated['payment_method'] === 'facilita_wallet') {
            $request->validate([
                'wallet_pin' => ['required', 'digits_between:4,6'],
            ]);
            $wallet = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
            if (!$wallet->pin_hash) {
                $order->items()->delete();
                $order->delete();
                return redirect()
                    ->back()
                    ->withErrors(['Defina o PIN da carteira antes de usar a Carteira Facilita.'])
                    ->with('pin_required', true);
            }
            if ($blockUntil = $this->walletPinRateLimiter->blockedUntil($request->user()->id)) {
                if ($blockUntil->isFuture()) {
                    $order->items()->delete();
                    $order->delete();
                    return redirect()->back()->withErrors(['wallet_pin' => 'Muitas tentativas incorretas. Tente novamente em 15 minutos.']);
                }
            }
            if (!Hash::check($request->input('wallet_pin'), $wallet->pin_hash)) {
                $result = $this->walletPinRateLimiter->registerFailure($request->user()->id);
                $order->items()->delete();
                $order->delete();
                $message = $result['blocked']
                    ? 'Muitas tentativas incorretas. Tente novamente em 15 minutos.'
                    : 'PIN da carteira invalido.';
                return redirect()->back()
                    ->withErrors(['wallet_pin' => $message])
                    ->with('pin_invalid', true);
            }
            $this->walletPinRateLimiter->clear($request->user()->id);
            if ($wallet->balance_available < $finalTotal) {
                $order->update(['status' => 'rejected']);
                $order->items()->delete();
                $order->delete();
                return redirect()->back()->withErrors(['Saldo insuficiente na carteira.']);
            }

            $wallet->update([
                'balance_available' => $wallet->balance_available - $finalTotal,
                'balance_blocked' => $wallet->balance_blocked + $finalTotal,
            ]);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'order_id' => $order->id,
                'type' => 'block',
                'amount' => $finalTotal,
                'from_user_id' => $request->user()->id,
                'description' => 'Bloqueio de saldo para compra',
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('status', 'Pedido criado. Aguarde confirmacao do vendedor.')
            ->with('cart_cleared', true);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:express,facilita_wallet'],
            'delivery_mode' => ['required', 'string', 'in:pickup,delivery'],
        ]);

        $items = CartItem::with('product.company')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->back()->withErrors(['Carrinho vazio, adicione para comprar.']);
        }

        $deliveryLatitude = null;
        $deliveryLongitude = null;
        $deliveryAccuracy = null;

        if ($validated['delivery_mode'] === 'delivery') {
            $validated = array_merge($validated, $request->validate([
                'delivery_latitude' => ['required', 'numeric', 'between:-90,90'],
                'delivery_longitude' => ['required', 'numeric', 'between:-180,180'],
                'delivery_accuracy' => ['nullable', 'numeric', 'min:0'],
            ]));
            $deliveryLatitude = $validated['delivery_latitude'];
            $deliveryLongitude = $validated['delivery_longitude'];
            $deliveryAccuracy = $validated['delivery_accuracy'] ?? null;

            $notDeliverable = $items->first(fn (CartItem $item) => !$item->product?->entrega_disponivel);
            if ($notDeliverable) {
                return redirect()->back()->withErrors(['Existem produtos no carrinho sem opcao de entrega.']);
            }
        }

        $walletForCheckout = null;
        if ($validated['payment_method'] === 'facilita_wallet') {
            $request->validate([
                'wallet_pin' => ['required', 'digits_between:4,6'],
            ]);
            $walletForCheckout = Wallet::firstOrCreate(['user_id' => $request->user()->id]);
            if (!$walletForCheckout->pin_hash) {
                return redirect()
                    ->back()
                    ->withErrors(['Defina o PIN da carteira antes de usar a Carteira Facilita.'])
                    ->with('pin_required', true);
            }
            if ($blockUntil = $this->walletPinRateLimiter->blockedUntil($request->user()->id)) {
                if ($blockUntil->isFuture()) {
                    return redirect()->back()->withErrors(['wallet_pin' => 'Muitas tentativas incorretas. Tente novamente em 15 minutos.']);
                }
            }
            if (!Hash::check($request->input('wallet_pin'), $walletForCheckout->pin_hash)) {
                $result = $this->walletPinRateLimiter->registerFailure($request->user()->id);
                $message = $result['blocked']
                    ? 'Muitas tentativas incorretas. Tente novamente em 15 minutos.'
                    : 'PIN da carteira invalido.';
                return redirect()->back()
                    ->withErrors(['wallet_pin' => $message])
                    ->with('pin_invalid', true);
            }
            $this->walletPinRateLimiter->clear($request->user()->id);
        }

        $grouped = $items->groupBy(fn (CartItem $item) => $item->product->company_id);
        $groupDelivery = [];
        $grandTotal = 0.0;
        $setting = $validated['delivery_mode'] === 'delivery'
            ? $this->resolveActiveDeliverySetting()
            : null;

        foreach ($grouped as $companyId => $companyItems) {
            $itemsTotal = (float) $companyItems->sum(fn (CartItem $item) => $item->unit_price * $item->quantity);
            $fee = 0.0;
            $distance = null;

            if ($validated['delivery_mode'] === 'delivery') {
                $company = $companyItems->first()->product->company;
                $baseRate = (float) $companyItems->max(fn (CartItem $item) => (float) ($item->product->taxa_entrega_base ?? 0));
                $delivery = $this->calculateDelivery($company, $deliveryLatitude, $deliveryLongitude, $baseRate, false, $setting);
                $fee = $delivery['fee'];
                $distance = $delivery['distance_km'];
            }

            $orderTotal = $itemsTotal + $fee;
            $grandTotal += $orderTotal;
            $groupDelivery[(int) $companyId] = [
                'fee' => $fee,
                'distance_km' => $distance,
                'order_total' => $orderTotal,
            ];
        }

        if ($validated['payment_method'] === 'facilita_wallet') {
            if (!$walletForCheckout || $walletForCheckout->balance_available < $grandTotal) {
                return redirect()->back()->withErrors(['Saldo insuficiente na carteira.']);
            }
        }

        foreach ($grouped as $companyId => $companyItems) {
            $total = $groupDelivery[(int) $companyId]['order_total'];

            $order = Order::create([
                'buyer_user_id' => $request->user()->id,
                'company_id' => (int) $companyId,
                'status' => 'pending_payment',
                'payment_method' => $validated['payment_method'],
                'delivery_mode' => $validated['delivery_mode'],
                'total' => $total,
                'delivery_fee' => $groupDelivery[(int) $companyId]['fee'],
                'delivery_distance_km' => $groupDelivery[(int) $companyId]['distance_km'],
                'delivery_latitude' => $validated['delivery_mode'] === 'delivery' ? $deliveryLatitude : null,
                'delivery_longitude' => $validated['delivery_mode'] === 'delivery' ? $deliveryLongitude : null,
                'delivery_accuracy' => $validated['delivery_mode'] === 'delivery' ? $deliveryAccuracy : null,
            ]);

            foreach ($companyItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'company_product_id' => $item->company_product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->unit_price * $item->quantity,
                ]);
            }

            if ($validated['payment_method'] === 'facilita_wallet') {
                $walletForCheckout->balance_available -= $total;
                $walletForCheckout->balance_blocked += $total;
                $walletForCheckout->save();

                WalletTransaction::create([
                    'wallet_id' => $walletForCheckout->id,
                    'order_id' => $order->id,
                    'type' => 'block',
                    'amount' => $total,
                    'from_user_id' => $request->user()->id,
                    'description' => 'Bloqueio de saldo para compra',
                ]);
            }
        }

        CartItem::where('user_id', $request->user()->id)->delete();

        return redirect()->route('cart.index')->with('status', 'Pedido criado. Aguarde confirmacao do vendedor.');
    }

    public function count(Request $request)
    {
        $count = CartItem::where('user_id', $request->user()->id)->sum('quantity');

        return response()->json([
            'count' => (int) $count,
        ]);
    }

    private function estimateCartDelivery($items): ?float
    {
        $user = auth()->user();
        return $this->estimateCartDeliveryForCoordinates(
            $items,
            $user && $user->latitude !== null ? (float) $user->latitude : null,
            $user && $user->longitude !== null ? (float) $user->longitude : null
        );
    }

    private function estimateCartDeliveryForCoordinates($items, ?float $buyerLatitude, ?float $buyerLongitude): ?float
    {
        if ($buyerLatitude === null || $buyerLongitude === null || $items->isEmpty()) {
            return null;
        }

        $setting = $this->resolveActiveDeliverySetting(true);
        if (!$setting) {
            return null;
        }

        $grouped = $items->groupBy(fn (CartItem $item) => $item->product->company_id);
        $sum = 0.0;

        foreach ($grouped as $companyItems) {
            $first = $companyItems->first();
            if (!$first || !$first->product?->entrega_disponivel) {
                return null;
            }
            $company = $first->product->company;
            $baseRate = (float) $companyItems->max(fn (CartItem $item) => (float) ($item->product->taxa_entrega_base ?? 0));
            $delivery = $this->calculateDelivery($company, $buyerLatitude, $buyerLongitude, $baseRate, true, $setting);
            if (!$delivery) {
                return null;
            }
            $sum += $delivery['fee'];
        }

        return round($sum, 2);
    }

    private function calculateDelivery(
        ?Company $company,
        ?float $buyerLatitude,
        ?float $buyerLongitude,
        float $baseRate = 0,
        bool $silent = false,
        ?DeliverySetting $setting = null
    ): ?array {
        if ($buyerLatitude === null || $buyerLongitude === null) {
            if ($silent) {
                return null;
            }
            throw ValidationException::withMessages([
                'delivery_location' => 'Para calcular o valor da entrega, precisamos da sua localizacao.',
            ]);
        }

        if (!$company || $company->latitude === null || $company->longitude === null) {
            if ($silent) {
                return null;
            }
            throw ValidationException::withMessages([
                'delivery_company' => 'A empresa ainda nao possui localizacao para entrega.',
            ]);
        }

        $setting = $setting ?? $this->resolveActiveDeliverySetting($silent);

        if (!$setting) {
            if ($silent) {
                return null;
            }
            throw ValidationException::withMessages([
                'delivery_settings' => 'As configuracoes de entrega ainda nao foram definidas pelo administrador.',
            ]);
        }

        $distanceKm = $this->haversineDistanceKm(
            (float) $company->latitude,
            (float) $company->longitude,
            (float) $buyerLatitude,
            (float) $buyerLongitude
        );

        $baseValue = $distanceKm * (float) $setting->valor_por_km;
        $platformFee = $distanceKm > 5
            ? ($baseValue * ((float) $setting->percentual_plataforma / 100))
            : 0;

        $final = $baseValue + $platformFee + max(0, $baseRate);

        return [
            'distance_km' => round($distanceKm, 2),
            'fee' => round($final, 2),
        ];
    }

    private function resolveActiveDeliverySetting(bool $silent = false): ?DeliverySetting
    {
        $setting = DeliverySetting::query()
            ->where('ativo', true)
            ->latest('id')
            ->first();

        if (!$setting && !$silent) {
            throw ValidationException::withMessages([
                'delivery_settings' => 'As configuracoes de entrega ainda nao foram definidas pelo administrador.',
            ]);
        }

        return $setting;
    }

    private function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
