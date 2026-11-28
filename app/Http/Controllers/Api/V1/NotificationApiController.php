<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Shared Notification API Controller cho toàn bộ 5 vai trò
 * (Admin, Property Manager, Sales, Accountant, Tenant).
 */
class NotificationApiController extends BaseApiController
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    /**
     * GET /api/v1/notifications
     * Lấy danh sách thông báo đồng bộ & số lượng chưa đọc theo đúng role/phạm vi user.
     */
    public function index(Request $request): JsonResponse
    {
        $user = auth('sanctum')->user() ?? $request->user();
        $limit = max(1, min(50, (int) $request->input('limit', 20)));

        $feed = $this->notificationService->getFeedForUser($user, $limit);

        return $this->successResponse($feed, 'Lấy danh sách thông báo thành công.');
    }

    /**
     * PATCH /api/v1/notifications/{key}/read
     * Đánh dấu 1 thông báo đã đọc bền vững theo user.
     */
    public function markRead(string $key, Request $request): JsonResponse
    {
        $user = auth('sanctum')->user() ?? $request->user();
        $decodedKey = urldecode($key);
        $this->notificationService->markAsRead($user, $decodedKey);

        $feed = $this->notificationService->getFeedForUser($user, 20);

        return $this->successResponse([
            'marked_key'   => $decodedKey,
            'unread_count' => $feed['unread_count'],
        ], 'Đã đánh dấu thông báo là đã đọc.');
    }

    /**
     * POST /api/v1/notifications/read-all
     * Đánh dấu tất cả thông báo hiện có của user là đã đọc.
     */
    public function markAllRead(Request $request): JsonResponse
    {
        $user = auth('sanctum')->user() ?? $request->user();
        $markedCount = $this->notificationService->markAllAsRead($user);

        return $this->successResponse([
            'marked_count' => $markedCount,
            'unread_count' => 0,
        ], 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
