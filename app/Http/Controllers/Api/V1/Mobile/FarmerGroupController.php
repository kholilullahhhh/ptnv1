<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Mobile\FarmerGroupResource;
use App\Models\FarmerGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
     * POST /api/v1/mobile/farmer-groups
     * Tambah kelompok tani baru.
     */
    public function store(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:150'],
            'leader_user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('farmer_groups', 'leader_user_id')->whereNull('deleted_at'),
            ],
            'address'        => ['nullable', 'string'],
            'village'        => ['nullable', 'string', 'max:100'],
            'district'       => ['nullable', 'string', 'max:100'],
            'phone'          => ['nullable', 'string', 'max:30'],
            'founded_at'     => ['nullable', 'date'],
            'status'         => ['nullable', Rule::in(['active', 'inactive'])],
            'notes'          => ['nullable', 'string'],
        ]);

        // Default status active jika tidak dikirim
        $validated['status'] = $validated['status'] ?? 'active';

        $group = FarmerGroup::create($validated);

        return (new FarmerGroupResource($group->load('leader')->loadCount('members')))
            ->additional([
                'success' => true,
                'message' => 'Kelompok tani berhasil ditambahkan.',
            ])
            ->response()
            ->setStatusCode(201);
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
