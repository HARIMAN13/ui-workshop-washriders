<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $user = Auth::user();

        $partnerIds = collect();

        if ($user->role === 'customer') {
            $orders = Order::where('customer_id', $userId)->get();
            $partnerIds = $partnerIds->merge($orders->pluck('mitra_id'))->merge($orders->pluck('kurir_id'));
        } elseif ($user->role === 'mitra') {
            $orders = Order::where('mitra_id', $userId)->get();
            $partnerIds = $partnerIds->merge($orders->pluck('customer_id'))->merge($orders->pluck('kurir_id'));
        } elseif ($user->role === 'kurir') {
            $orders = Order::where('kurir_id', $userId)->get();
            $partnerIds = $partnerIds->merge($orders->pluck('customer_id'))->merge($orders->pluck('mitra_id'));
        }

        $partnerIds = $partnerIds->merge(Chat::where('sender_id', $userId)->pluck('receiver_id'))
            ->merge(Chat::where('receiver_id', $userId)->pluck('sender_id'))
            ->filter()
            ->unique();

        $contacts = User::whereIn('id', $partnerIds)->get()->map(function($contact) use ($userId) {
            $lastMsg = Chat::where(function($q) use ($userId, $contact) {
                $q->where('sender_id', $userId)->where('receiver_id', $contact->id);
            })->orWhere(function($q) use ($userId, $contact) {
                $q->where('sender_id', $contact->id)->where('receiver_id', $userId);
            })->orderByDesc('created_at')->first();

            $unread = Chat::where('sender_id', $contact->id)->where('receiver_id', $userId)->where('is_read', false)->count();

            return [
                'id' => $contact->id,
                'name' => $contact->name,
                'role' => $contact->role,
                'avatar' => strtoupper(substr($contact->name, 0, 2)),
                'lastMsg' => $lastMsg ? $lastMsg->pesan : 'Mulai percakapan',
                'time' => $lastMsg ? $lastMsg->created_at->diffForHumans(null, true, true) : '',
                'created_at' => $lastMsg ? $lastMsg->created_at : $contact->created_at,
                'unread' => $unread
            ];
        })->sortByDesc('created_at')->values();

        $chats = [
            'mitra' => $contacts->where('role', 'mitra')->values(),
            'kurir' => $contacts->where('role', 'kurir')->values(),
            'customer' => $contacts->where('role', 'customer')->values(),
        ];

        return view('dashboard.chat', compact('chats'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'pesan'       => 'required|string|max:1000',
            'order_id'    => 'nullable|exists:orders,id',
        ]);

        $chat = Chat::create([
            'order_id'    => $request->order_id,
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'pesan'       => $request->pesan,
        ]);

        $receiver = User::find($request->receiver_id);
        if ($receiver) {
            $senderName = Auth::user()->name;
            $receiver->notify(new \App\Notifications\AppNotification(
                'Pesan Baru',
                "Pesan dari {$senderName}: " . \Illuminate\Support\Str::limit($request->pesan, 50),
                'chat',
                route('chat')
            ));
        }

        // --- DUMMY AUTO-REPLY SIMULATION ---
        if (session('dummy_active')) {
            $msgLower = strtolower($request->pesan);
            if (str_contains($msgLower, 'ping') || str_contains($msgLower, 'halo') || str_contains($msgLower, 'p')) {
                $replyMsg = 'Halo! Ya, ada yang bisa dibantu?';
            } elseif (str_contains($msgLower, 'cuci')) {
                $replyMsg = 'Oke, tolong dicuci yang bersih ya!';
            } elseif (str_contains($msgLower, 'selesai')) {
                $replyMsg = 'Wah mantap, terima kasih banyak!';
            } else {
                $replyMsg = 'Baik, siap! Terima kasih infonya.';
            }

            Chat::create([
                'order_id'    => $request->order_id,
                'sender_id'   => $request->receiver_id,
                'receiver_id' => Auth::id(),
                'pesan'       => '[Otomatis] ' . $replyMsg,
            ]);
            
            // Notify back to sender (the current user)
            Auth::user()->notify(new \App\Notifications\AppNotification(
                'Pesan Baru',
                "Balasan otomatis: " . \Illuminate\Support\Str::limit($replyMsg, 50),
                'chat',
                route('chat')
            ));
        }
        // --- END DUMMY ---

        if ($request->wantsJson() || $request->ajax() || $request->header('Accept') == 'application/json') {
            return response()->json(['success' => true, 'chat' => $chat]);
        }

        return back()->with('success', 'Pesan terkirim.');
    }

    public function getMessages(Request $request)
    {
        $userId = Auth::id();
        $partnerId = $request->partner_id;
        $orderId = $request->order_id;

        $messages = Chat::where(function ($q) use ($userId, $partnerId) {
                $q->where('sender_id', $userId)->where('receiver_id', $partnerId);
            })
            ->orWhere(function ($q) use ($userId, $partnerId) {
                $q->where('sender_id', $partnerId)->where('receiver_id', $userId);
            })
            ->when($orderId, fn($q) => $q->where('order_id', $orderId))
            ->orderBy('created_at')
            ->get()->map(function($msg) use ($userId) {
                return [
                    'id' => $msg->id,
                    'pesan' => $msg->pesan,
                    'is_mine' => $msg->sender_id === $userId,
                    'time' => $msg->created_at->format('H:i'),
                    'sender_id' => $msg->sender_id,
                ];
            });

        // Mark as read
        Chat::where('sender_id', $partnerId)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    public static function sendSystemMessage($orderId, $receiverId, $pesan)
    {
        if (!Auth::check()) return;

        Chat::create([
            'order_id' => $orderId,
            'sender_id' => Auth::id(),
            'receiver_id' => $receiverId,
            'pesan' => "🤖 [SISTEM] " . $pesan,
        ]);
    }
}
