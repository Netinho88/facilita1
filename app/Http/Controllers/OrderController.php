<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function confirmPayment(Request $request, Order $order)
    {
        $company = $request->user()->company;
        if (!$company || $order->company_id !== $company->id) {
            abort(403);
        }

        if ($order->status !== 'pending_payment') {
            return redirect()->back();
        }

        if ($order->payment_method === 'facilita_wallet') {
            $buyerWallet = Wallet::firstOrCreate(['user_id' => $order->buyer_user_id]);
            $sellerWallet = Wallet::firstOrCreate(['user_id' => $company->user_id]);

            $amount = (float) $order->total;
            $blocked = $buyerWallet->balance_blocked;
            $transferAmount = min($blocked, $amount);

            $buyerWallet->update([
                'balance_blocked' => $buyerWallet->balance_blocked - $transferAmount,
            ]);

            $sellerWallet->update([
                'balance_available' => $sellerWallet->balance_available + $transferAmount,
            ]);

            WalletTransaction::create([
                'wallet_id' => $buyerWallet->id,
                'order_id' => $order->id,
                'type' => 'transfer_out',
                'amount' => $transferAmount,
                'from_user_id' => $order->buyer_user_id,
                'to_user_id' => $company->user_id,
                'description' => 'Transferencia para vendedor',
            ]);

            WalletTransaction::create([
                'wallet_id' => $sellerWallet->id,
                'order_id' => $order->id,
                'type' => 'transfer_in',
                'amount' => $transferAmount,
                'from_user_id' => $order->buyer_user_id,
                'to_user_id' => $company->user_id,
                'description' => 'Recebimento de venda',
            ]);
        }

        $order->update(['status' => 'confirmed']);

        return redirect()->back()->with('status', 'Pagamento confirmado.');
    }

    public function reject(Request $request, Order $order)
    {
        $company = $request->user()->company;
        if (!$company || $order->company_id !== $company->id) {
            abort(403);
        }

        if ($order->status !== 'pending_payment') {
            return redirect()->back();
        }

        if ($order->payment_method === 'facilita_wallet') {
            $buyerWallet = Wallet::firstOrCreate(['user_id' => $order->buyer_user_id]);
            $amount = (float) $order->total;
            $blocked = $buyerWallet->balance_blocked;
            $refundAmount = min($blocked, $amount);

            $buyerWallet->update([
                'balance_available' => $buyerWallet->balance_available + $refundAmount,
                'balance_blocked' => $buyerWallet->balance_blocked - $refundAmount,
            ]);

            WalletTransaction::create([
                'wallet_id' => $buyerWallet->id,
                'order_id' => $order->id,
                'type' => 'refund',
                'amount' => $refundAmount,
                'from_user_id' => $company->user_id,
                'to_user_id' => $order->buyer_user_id,
                'description' => 'Estorno de saldo',
            ]);
        }

        $order->update(['status' => 'rejected']);

        return redirect()->back()->with('status', 'Pedido recusado.');
    }

    public function pendingCount(Request $request)
    {
        $company = $request->user()->company;
        if (!$company) {
            return response()->json(['count' => 0]);
        }

        $count = Order::where('company_id', $company->id)
            ->where('status', 'pending_payment')
            ->count();

        return response()->json(['count' => (int) $count]);
    }

    public function destroyBuyer(Request $request, Order $order)
    {
        if ($order->buyer_user_id !== $request->user()->id) {
            abort(403);
        }

        $order->delete();

        return redirect()->back()->with('status', 'Compra removida.');
    }

    public function destroySeller(Request $request, Order $order)
    {
        $company = $request->user()->company;
        if (!$company || $order->company_id !== $company->id) {
            abort(403);
        }

        $order->delete();

        return redirect()->back()->with('status', 'Venda removida.');
    }
}
