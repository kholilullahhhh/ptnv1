<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Mobile\FarmerGroupResource;
use App\Models\FarmerGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerGroupController extends Controller
{
    /**
     * GET /api/v1/mobile/farmer-groups
     * Daftar semua kelompok tani (paginated).
     */
    public function index(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        $groups = FarmerGroup::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('village', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->with('leader')
            ->withCount('members')
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return FarmerGroupResource::collection($groups)
            ->additional([
                'success' => true,
                'message' => 'Daftar kelompok tani berhasil diambil.',
            ])
            ->response();
    }

    /**
     * GET /api/v1/mobile/farmer-groups/{id}
     * Detail kelompok tani.
     */
    public function show(int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $group = FarmerGroup::query()
            ->with('leader')
            ->withCount('members')
            ->find($id);

        if (! $group) {
            return response()->json([
                'success' => false,
                'message' => 'Kelompok tani tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kelompok tani berhasil diambil.',
            'data'    => new FarmerGroupResource($group),
        ]);
    }
}
