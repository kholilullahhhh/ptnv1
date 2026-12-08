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

    /**
     * GET /api/v1/mobile/farmers/by-group/{groupId}
     * Daftar petani (role farmer) yang tergabung dalam kelompok tertentu.
     */
    public function byGroup(Request $request, int $groupId): JsonResponse
    {
        Auth::shouldUse('collector');

        // Pastikan kelompok ada
        $group = \App\Models\FarmerGroup::find($groupId);

        if (! $group) {
            return response()->json([
                'success' => false,
                'message' => 'Kelompok tani tidak ditemukan.',
            ], 404);
        }

        $farmers = User::farmers()
            ->whereHas('farmerProfile', function ($q) use ($groupId) {
                $q->where('farmer_group_id', $groupId);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->with(['role', 'farmerProfile'])
            ->withCount('lands')
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return FarmerResource::collection($farmers)
            ->additional([
                'success' => true,
                'message' => 'Daftar petani kelompok "' . $group->name . '" berhasil diambil.',
                'meta'    => [
                    'group' => [
                        'id'   => $group->id,
                        'name' => $group->name,
                    ],
                ],
            ])
            ->response();
    }

    /**
     * GET /api/v1/mobile/farmers/{id}
     * Detail satu petani (role farmer) berdasarkan ID.
     */
    public function show(int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $farmer = User::farmers()
            ->with(['role', 'farmerProfile.group'])
            ->withCount('lands')
            ->find($id);

        if (! $farmer) {
            return response()->json([
                'success' => false,
                'message' => 'Petani tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail petani berhasil diambil.',
            'data'    => new FarmerResource($farmer),
        ]);
    }
}