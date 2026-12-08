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
     */
    public function index(LoginMobileRequest $request): JsonResponse
    {
        // Jadikan guard "collector" sebagai default agar ActivityLogService
        // yang memakai Auth::user()/Auth::id() membaca collector yang benar.
        Auth::shouldUse('collector');

        $guard = auth('collector');

        // "remember" => token berlaku 30 hari, selain itu pakai TTL default (config/jwt.php)
        if ($request->boolean('remember')) {
            $guard->setTTL(60 * 24 * 30);
        }

        $token = $guard
            ->claims(['client' => 'mobile'])
            ->attempt($request->safe()->only(['username', 'password']));

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau password tidak sesuai.',
            ], 401);
        }

        $this->activityLogService->logLogin();

        return (new LoginMobileResource($guard->user(), $token))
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
            'data'    => new CollectorResource(auth('collector')->user()),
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