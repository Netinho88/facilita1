<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $conversations = Conversation::with(['buyer', 'seller'])
            ->where('buyer_user_id', $userId)
            ->orWhere('seller_user_id', $userId)
            ->latest()
            ->get();

        return view('chat.index', [
            'conversations' => $conversations,
        ]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;
        if ($conversation->buyer_user_id !== $userId && $conversation->seller_user_id !== $userId) {
            abort(403);
        }

        $conversation->messages()
            ->where('sender_user_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with('sender')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values();

        return view('chat.show', [
            'conversation' => $conversation->load(['buyer', 'seller']),
            'messages' => $messages,
        ]);
    }

    public function start(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
            'buyer_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'seller_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $buyerId = $request->user()->id;
        $sellerId = null;

        if (!empty($validated['order_id'])) {
            $order = Order::findOrFail($validated['order_id']);
            if ($order->buyer_user_id !== $buyerId && ($order->company?->user_id ?? null) !== $buyerId) {
                abort(403);
            }
            $sellerId = $order->company?->user_id;
            $buyerId = $order->buyer_user_id;
        } elseif (!empty($validated['company_id'])) {
            $company = Company::findOrFail($validated['company_id']);
            $sellerId = $company->user_id;
            if (!empty($validated['buyer_user_id'])) {
                $buyerId = (int) $validated['buyer_user_id'];
            }
        } elseif (!empty($validated['seller_user_id'])) {
            $sellerId = (int) $validated['seller_user_id'];
        }

        if (!$sellerId) {
            abort(404);
        }

        if ($buyerId === $sellerId) {
            return redirect()->route('chat.index')->with('status', 'Nao e possivel iniciar conversa com seu proprio usuario.');
        }

        $conversation = Conversation::firstOrCreate([
            'buyer_user_id' => $buyerId,
            'seller_user_id' => $sellerId,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;
        if ($conversation->buyer_user_id !== $userId && $conversation->seller_user_id !== $userId) {
            abort(403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_user_id' => $userId,
            'content' => $validated['content'],
        ]);

        return response()->json([
            'id' => $message->id,
            'content' => $message->content,
            'sender_id' => $message->sender_user_id,
            'created_at' => $message->created_at->toDateTimeString(),
        ]);
    }

    public function poll(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;
        if ($conversation->buyer_user_id !== $userId && $conversation->seller_user_id !== $userId) {
            abort(403);
        }

        $after = (int) $request->query('after', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->get()
            ->map(function (Message $message) {
                return [
                    'id' => $message->id,
                    'content' => $message->content,
                    'sender_id' => $message->sender_user_id,
                    'sender_name' => $message->sender?->name,
                    'created_at' => $message->created_at->toDateTimeString(),
                ];
            });

        return response()->json([
            'messages' => $messages,
        ]);
    }

    public function deleteMessage(Request $request, Message $message)
    {
        $userId = $request->user()->id;
        if ($message->sender_user_id !== $userId) {
            abort(403);
        }

        $message->delete();

        return response()->json(['ok' => true]);
    }

    public function unreadCount(Request $request)
    {
        $userId = $request->user()->id;

        $unread = Message::query()
            ->where('sender_user_id', '!=', $userId)
            ->whereIn('conversation_id', function ($query) use ($userId) {
                $query->select('id')
                    ->from('conversations')
                    ->where('buyer_user_id', $userId)
                    ->orWhere('seller_user_id', $userId);
            })
            ->where(function ($query) {
                $query->whereNull('read_at')
                    ->orWhere('read_at', '0000-00-00 00:00:00');
            })
            ->count();

        return response()->json([
            'unread' => (int) $unread,
        ]);
    }
}
