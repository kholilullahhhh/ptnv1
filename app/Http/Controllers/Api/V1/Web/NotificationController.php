<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\NotificationResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NotificationController extends Controller
{
    /**
     * GET /api/v1/web/notifications?per_page=20
     * Notifikasi milik user yang login, terbaru lebih dulu.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate((int) ($validated['per_page'] ?? 20));

        return NotificationResource::collection($notifications)
            ->additional([
                'success'      => true,
                // Untuk badge jumlah notifikasi belum dibaca
                'unread_count' => $user->unreadNotifications()->count(),
            ]);
    }

    /**
     * POST /api/v1/web/notifications/{id}/read
     */
    public function markRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return (new NotificationResource($notification->refresh()))
            ->additional([
                'success' => true,
                'message' => 'Notifikasi ditandai dibaca.',
            ])
            ->response();
    }

    /**
     * POST /api/v1/web/notifications/read-all
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $unread = $request->user()->unreadNotifications;
        $count = $unread->count();

        $unread->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Semua notifikasi ditandai dibaca.',
            'marked'  => $count,
        ]);
    }
}
