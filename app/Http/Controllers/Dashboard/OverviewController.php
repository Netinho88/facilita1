<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyFavorite;
use App\Models\CompanyProduct;
use App\Models\CompanyProductReaction;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user()->loadMissing(['wallet', 'company']);

        $ordersQuery = Order::with('company')
            ->where('buyer_user_id', $user->id);

        $recentOrders = (clone $ordersQuery)
            ->latest()
            ->take(5)
            ->get();

        $openStatuses = ['pending_payment', 'processing', 'awaiting_delivery', 'pending_confirmation'];

        $openOrdersCount = (clone $ordersQuery)
            ->whereIn('status', $openStatuses)
            ->count();

        $deliveredOrders = (clone $ordersQuery)
            ->where('status', 'delivered')
            ->count();

        $totalSpent = (clone $ordersQuery)->sum('total');
        $spent30Days = (clone $ordersQuery)
            ->where('created_at', '>=', now()->subDays(30))
            ->sum('total');

        $favoriteCompaniesCount = CompanyFavorite::where('user_id', $user->id)->count();

        $topProducts = OrderItem::query()
            ->select('company_product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total_price) as total_amount'))
            ->whereHas('order', function ($query) use ($user) {
                $query->where('buyer_user_id', $user->id);
            })
            ->with(['product.company'])
            ->groupBy('company_product_id')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();

        $recentProducts = CompanyProductReaction::with('product.company')
            ->where('user_id', $user->id)
            ->latest()
            ->take(8)
            ->get()
            ->pluck('product')
            ->filter();

        if ($recentProducts->isEmpty()) {
            $recentProducts = $topProducts
                ->pluck('product')
                ->filter();
        }

        if ($recentProducts->isEmpty()) {
            $recentProducts = CompanyProduct::query()
                ->with('company')
                ->latest()
                ->take(6)
                ->get();
        }

        $recentProducts = $recentProducts->unique('id')->values();

        $nearbyCompanies = collect();
        if ($user->latitude !== null && $user->longitude !== null) {
            $lat = $user->latitude;
            $lng = $user->longitude;
            $haversine = '(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))';
            $nearbyCompanies = Company::query()
                ->select('companies.*')
                ->selectRaw("$haversine as distance_km", [$lat, $lng, $lat])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderBy('distance_km')
                ->take(6)
                ->get();
        }

        $activityFeed = $this->buildActivityFeed($user->id);

        return view('dashboard.index', [
            'user' => $user,
            'recentOrders' => $recentOrders,
            'openOrdersCount' => $openOrdersCount,
            'deliveredOrders' => $deliveredOrders,
            'totalSpent' => $totalSpent,
            'spent30Days' => $spent30Days,
            'walletBalance' => optional($user->wallet)->balance_available ?? 0,
            'favoriteCompaniesCount' => $favoriteCompaniesCount,
            'topProducts' => $topProducts,
            'recentProducts' => $recentProducts,
            'nearbyCompanies' => $nearbyCompanies,
            'activityFeed' => $activityFeed,
        ]);
    }

    private function buildActivityFeed(int $userId): Collection
    {
        $orders = Order::with('company')
            ->where('buyer_user_id', $userId)
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Order $order) {
                return [
                    'type' => 'order',
                    'title' => 'Pedido #' . $order->id,
                    'description' => optional($order->company)->company_name
                        ? 'Compra em ' . $order->company->company_name
                        : 'Compra realizada na plataforma',
                    'status' => ucfirst(str_replace('_', ' ', $order->status)),
                    'amount' => $order->total,
                    'timestamp' => $order->created_at,
                    'icon' => 'shopping-bag',
                ];
            });

        $favorites = CompanyFavorite::with('company')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get()
            ->map(function (CompanyFavorite $favorite) {
                return [
                    'type' => 'favorite',
                    'title' => 'Empresa salva',
                    'description' => optional($favorite->company)->company_name ?? 'Empresa favorita',
                    'status' => 'Favoritada',
                    'amount' => null,
                    'timestamp' => $favorite->created_at,
                    'icon' => 'star',
                ];
            });

        $reactions = CompanyProductReaction::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get()
            ->map(function (CompanyProductReaction $reaction) {
                return [
                    'type' => 'reaction',
                    'title' => 'Interacao com produto',
                    'description' => optional($reaction->product)->name ?? 'Produto',
                    'status' => ucfirst($reaction->reaction ?? 'gostou'),
                    'amount' => null,
                    'timestamp' => $reaction->created_at,
                    'icon' => 'eye',
                ];
            });

        return $orders
            ->merge($favorites)
            ->merge($reactions)
            ->sortByDesc('timestamp')
            ->values()
            ->take(8);
    }
}
