<?php

namespace App\Http\Controllers;

use App\Models\CompanyProduct;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PriceOffer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function create(Request $request, CompanyProduct $product)
    {
        $validated = $request->validate([
            'offered_price' => ['required', 'numeric', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        PriceOffer::create([
            'buyer_user_id' => $request->user()->id,
            'company_id' => $product->company_id,
            'company_product_id' => $product->id,
            'offered_price' => $validated['offered_price'],
            'status' => 'pending',
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->back()->with('status', 'Proposta enviada ao vendedor.');
    }

    public function accept(Request $request, PriceOffer $offer)
    {
        $company = $request->user()->company;
        if (!$company || $offer->company_id !== $company->id) {
            abort(403);
        }

        if ($offer->status !== 'pending') {
            return redirect()->back();
        }

        $offer->update(['status' => 'accepted']);

        $order = Order::create([
            'buyer_user_id' => $offer->buyer_user_id,
            'company_id' => $offer->company_id,
            'status' => 'pending_payment',
            'payment_method' => 'negociado',
            'total' => $offer->offered_price,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'company_product_id' => $offer->company_product_id,
            'quantity' => 1,
            'unit_price' => $offer->offered_price,
            'total_price' => $offer->offered_price,
        ]);

        return redirect()->back()->with('status', 'Proposta aceita. Pedido criado.');
    }

    public function reject(Request $request, PriceOffer $offer)
    {
        $company = $request->user()->company;
        if (!$company || $offer->company_id !== $company->id) {
            abort(403);
        }

        if ($offer->status !== 'pending') {
            return redirect()->back();
        }

        $offer->update(['status' => 'rejected']);

        return redirect()->back()->with('status', 'Proposta recusada.');
    }
}
