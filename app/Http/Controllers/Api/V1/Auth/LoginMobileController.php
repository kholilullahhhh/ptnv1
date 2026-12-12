<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginMobileRequest;
use App\Http\Resources\Mobile\CollectorResource;
use App\Http\Resources\Mobile\LoginMobileResource;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginMobileController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * POST /api/v1/mobile/auth/login
     * Login collector (user dengan role "collector") dari tabel users.
     */
    public function index(LoginMobileRequest $request): JsonResponse
    {
        // Guard "collector" kini memakai provider "users".
        Auth::shouldUse('collector');

        $guard = auth('collector');

        // "remember" => token berlaku 30 hari, selain itu pakai TTL default (config/jwt.php)
        if ($request->boolean('remember')) {
            $guard->setTTL(60 * 24 * 30);
        }

        $token = $guard
            ->claims(['client' => 'mobile'])
            ->attempt($request->safe()->only(['email', 'password']));

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password tidak sesuai.',
            ], 401);
        }

        $user = $guard->user();

        // Pastikan user ini memang ber-role collector
        if (! $user->hasRole('collector')) {
            // Token sudah terlanjur dibuat — invalidate agar tidak bisa dipakai
            $guard->logout();

            return response()->json([
                'success' => false,
                'message' => 'Akun ini bukan collector. Silakan gunakan aplikasi yang sesuai.',
            ], 403);
        }

        $this->activityLogService->logLogin();

        return (new LoginMobileResource($user->load('role'), $token))
            ->additional([
                'success' => true,
                'message' => 'Login berhasil.',
            ])
            ->response();
    }

    /**
     * GET /api/v1/mobile/auth/me
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => new CollectorResource(auth('collector')->user()->load('role')),
        ]);
    }

    /**
     * POST /api/v1/mobile/auth/logout
     */
    public function logout(): JsonResponse
    {
        // Log sebelum token di-invalidate
        $this->activityLogService->logLogout();

        auth('collector')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}
