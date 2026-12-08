<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Mobile\FarmerResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerController extends Controller
{
    /**
     * GET /api/v1/mobile/farmer/farmers/all
     * Semua petani (role farmer) tanpa pagination — untuk dropdown.
     */
    public function all(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        $farmers = User::farmers()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with('role')
            ->withCount('lands')
            ->orderBy('name')
            ->get();

        return FarmerResource::collection($farmers)
            ->additional([
                'success' => true,
                'message' => 'Semua petani berhasil diambil.',
            ])
            ->response();
    }
}
