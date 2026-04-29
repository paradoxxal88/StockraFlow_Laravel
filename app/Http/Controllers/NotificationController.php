<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * GET /notifications/feed
     * Returns last 20 notifications as JSON for the topbar dropdown.
     */
    public function feed()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(fn($n) => [
                'id'         => $n->id,
                'type'       => $n->type,
                'message'    => $n->message,
                'read'       => (bool) $n->is_read,
                'created_at' => $n->created_at->diffForHumans(),
                'url'        => $this->resolveUrl($n),
            ]);

        $unread_count = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unread_count,
        ]);
    }

    /**
     * PATCH /notifications/{notification}/read
     */
    public function markRead(Notification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        $notification->markAsRead();

        return response()->json(['ok' => true]);
    }

    /**
     * PATCH /notifications/read-all
     */
    public function markAllRead()
    {
        Notification::markAllReadForUser(auth()->id());

        return response()->json(['ok' => true]);
    }

    private function resolveUrl(Notification $notification): string
    {
        return match($notification->type) {
            'po_approved', 'po_rejected', 'po_submitted'
                => route('purchase-orders.index'),
            'delivery_received'
                => route('deliveries.index'),
            'low_stock'
                => route('inventory.low-stock'),
            'stock_out_recorded'
                => route('inventory.index'),
            default => '#',
        };
    }
}
