<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\LoginWebResource;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;

/**
 * Impersonate versi API (stateless / JWT).
 *
 * Tidak memakai ImpersonateService karena service itu berbasis session.
 * Di API, "login sebagai user lain" dilakukan dengan menerbitkan token baru
 * untuk user target yang membawa claim "impersonator_id" (id admin asal).
 */
class ImpersonateController extends Controller
{
    /** Masa berlaku token impersonate (menit). */
    private const IMPERSONATE_TTL = 60;

    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * POST /api/v1/web/impersonate/{id}/start
     */
    public function start(int $id): JsonResponse
    {
        $guard = auth('api');
        $admin = $guard->user()->loadMissing('role');

        // Hanya Super Admin yang boleh impersonate
        if (($admin->role->slug ?? null) !== 'super-admin') {
            return $this->error('Akses ditolak.', 403);
        }

        // Tidak boleh impersonate bertingkat
        if ($guard->payload()->get('impersonator_id')) {
            return $this->error('Anda sedang dalam mode impersonate. Kembali ke akun admin terlebih dahulu.', 422);
        }

        $target = User::with('role')->findOrFail($id);

        if ($target->is($admin)) {
            return $this->error('Tidak dapat impersonate akun sendiri.', 422);
        }

        // Dicatat sebelum berpindah akun, agar pelakunya tercatat sebagai admin
        $this->activityLogService->log(
            'impersonate_start',
            "Admin '{$admin->name}' mulai login sebagai '{$target->name}'",
            $target
        );

        $guard->setTTL(self::IMPERSONATE_TTL);

        $token = $guard
            ->claims(['client' => 'web', 'impersonator_id' => $admin->id])
            ->login($target);

        return (new LoginWebResource($target, $token))
            ->additional([
                'success'      => true,
                'message'      => "Anda sekarang login sebagai {$target->name}",
                'impersonator' => ['id' => $admin->id, 'name' => $admin->name],
            ])
            ->response();
    }

    /**
     * POST /api/v1/web/impersonate/stop
     * Kembali ke akun admin asal.
     */
    public function stop(): JsonResponse
    {
        $guard = auth('api');
        $impersonated = $guard->user();
        $adminId = $guard->payload()->get('impersonator_id');

        if (! $adminId) {
            return $this->error('Anda tidak sedang dalam mode impersonate.', 422);
        }

        $admin = User::with('role')->find($adminId);

        if (! $admin) {
            $guard->logout();

            return $this->error('Akun admin asal tidak ditemukan. Silakan login ulang.', 401);
        }

        // Dicatat dengan admin sebagai pelaku
        $guard->setUser($admin);
        $this->activityLogService->log(
            'impersonate_stop',
            "Admin '{$admin->name}' berhenti login sebagai '{$impersonated->name}'",
            $impersonated
        );

        // Cabut token impersonate, lalu terbitkan token baru untuk admin
        $guard->logout();

        $token = $guard
            ->claims(['client' => 'web'])
            ->login($admin);

        return (new LoginWebResource($admin, $token))
            ->additional([
                'success' => true,
                'message' => 'Berhasil kembali ke akun Admin.',
            ])
            ->response();
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
