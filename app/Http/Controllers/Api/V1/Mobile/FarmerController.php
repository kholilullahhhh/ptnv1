<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Mobile\FarmerResource;
use App\Models\FarmerProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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
     * POST /api/v1/mobile/farmers
     * Tambah petani baru (user role farmer + profil petani).
     */
    public function store(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        $validated = $request->validate([
            // Data User
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'string', 'min:8'],
            'avatar'    => ['nullable', 'string'],

            // Data FarmerProfile
            'farmer_group_id' => ['nullable', 'exists:farmer_groups,id'],
            'joined_at'       => ['nullable', 'date'],
            'nik'             => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('farmer_profiles', 'nik')->whereNull('deleted_at'),
            ],
            'birth_date'      => ['nullable', 'date'],
            'address'         => ['nullable', 'string'],
            'phone'           => ['nullable', 'string', 'max:30'],
            'bank_account'    => ['nullable', 'string', 'max:100'],
            'is_complete'     => ['nullable', 'boolean'],
        ]);

        $farmerRole = Role::where('slug', 'farmer')->first();

        if (! $farmerRole) {
            return response()->json([
                'success' => false,
                'message' => 'Role "farmer" belum tersedia di sistem.',
            ], 500);
        }

        $farmer = DB::transaction(function () use ($validated, $farmerRole) {
            // 1. Buat User
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id'  => $farmerRole->id,
                'avatar'   => $validated['avatar'] ?? null,
            ]);

            // 2. Buat FarmerProfile
            $user->farmerProfile()->create([
                'farmer_group_id' => $validated['farmer_group_id'] ?? null,
                'joined_at'       => $validated['joined_at'] ?? null,
                'nik'             => $validated['nik'] ?? null,
                'birth_date'      => $validated['birth_date'] ?? null,
                'address'         => $validated['address'] ?? null,
                'phone'           => $validated['phone'] ?? null,
                'bank_account'    => $validated['bank_account'] ?? null,
                'is_complete'     => $validated['is_complete'] ?? false,
            ]);

            return $user;
        });

        $farmer->load(['role', 'farmerProfile.group'])->loadCount('lands');

        return (new FarmerResource($farmer))
            ->additional([
                'success' => true,
                'message' => 'Petani berhasil ditambahkan.',
            ])
            ->response()
            ->setStatusCode(201);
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
