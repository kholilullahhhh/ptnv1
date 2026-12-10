<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\Web\LoginWebResource;
use App\Http\Resources\Web\UserResource;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LoginWebController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    /**
     * POST /api/v1/web/auth/login
     */
    public function index(LoginRequest $request): JsonResponse
    {
        // Jadikan guard "api" sebagai default agar ActivityLogService
        // yang memakai Auth::user()/Auth::id() membaca user yang benar.
        Auth::shouldUse('api');

        $guard = auth('api');

        // "remember" => token berlaku 30 hari, selain itu pakai TTL default (config/jwt.php)
        if ($request->boolean('remember')) {
            $guard->setTTL(60 * 24 * 30);
        }

        $token = $guard
            ->claims(['client' => 'web'])
            ->attempt($request->safe()->only(['email', 'password']));

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password tidak sesuai.',
            ], 401);
        }

        $this->activityLogService->logLogin();

        return (new LoginWebResource($guard->user()->load('role'), $token))
            ->additional([
                'success' => true,
                'message' => 'Login berhasil.',
            ])
            ->response();
    }

    /**
     * GET /api/v1/web/auth/me
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => new UserResource(auth('api')->user()->load('role')),
        ]);
    }

    /**
     * POST /api/v1/web/auth/logout
     */
    public function logout(): JsonResponse
    {
        // Log sebelum token di-invalidate
        $this->activityLogService->logLogout();

        auth('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}
