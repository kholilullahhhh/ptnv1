<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\ActivityLogResource;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * GET /api/v1/web/activity-logs
     * Daftar activity log (paginasi + filter).
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'action'       => ['sometimes', 'nullable', 'string', 'max:100'],
            'user_id'      => ['sometimes', 'nullable', 'integer'],
            'subject_type' => ['sometimes', 'nullable', 'string', 'max:255'],
            'start_date'   => ['sometimes', 'nullable', 'date'],
            'end_date'     => ['sometimes', 'nullable', 'date', 'after_or_equal:start_date'],
            'search'       => ['sometimes', 'nullable', 'string', 'max:100'],
            'per_page'     => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $filters = $this->filtersFrom($validated);

        $logs = $this->activityLogService->getPaginated(
            (int) ($validated['per_page'] ?? 15),
            $filters
        );

        // Hindari N+1 saat nama user ditampilkan
        $logs->getCollection()->loadMissing('user:id,name');

        return ActivityLogResource::collection($logs)
            ->additional(['success' => true, 'filters' => $filters]);
    }

    /**
     * GET /api/v1/web/activity-logs/filters
     * Pilihan untuk dropdown filter (aksi dan user).
     */
    public function filters(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'actions' => $this->activityLogService->getAvailableActions(),
                'users'   => User::select('id', 'name')->orderBy('name')->get(),
            ],
        ]);
    }

    /**
     * GET /api/v1/web/activity-logs/statistics?days=30
     */
    public function statistics(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'days' => ['sometimes', 'integer', 'min:1', 'max:365'],
        ]);

        $stats = $this->activityLogService->getStatistics((int) ($validated['days'] ?? 30));

        return response()->json([
            'success' => true,
            'data'    => $stats,
        ]);
    }

    /**
     * Ambil hanya filter yang terisi.
     */
    private function filtersFrom(array $validated): array
    {
        $filters = array_intersect_key($validated, array_flip([
            'action', 'user_id', 'subject_type', 'start_date', 'end_date', 'search',
        ]));

        return array_filter($filters, fn ($value) => $value !== null && $value !== '');
    }
}
