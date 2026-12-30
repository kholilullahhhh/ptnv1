<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Mobile\FarmerLandResource;
use App\Models\FarmerLand;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerLandController extends Controller
{
    /**
     * GET /api/v1/mobile/farmer-lands
     * Semua lahan petani (paginated), dengan filter opsional.
     */
    public function index(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');   

        $lands = FarmerLand::query()
            ->when($request->filled('farmer_id'), fn($q) => $q->where('farmer_id', $request->farmer_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->when($request->filled('variety_id'), fn($q) => $q->where('variety_id', $request->variety_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('land_code', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->with(['farmer', 'variety'])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return FarmerLandResource::collection($lands)
            ->additional([
                'success' => true,
                'message' => 'Daftar lahan petani berhasil diambil.',
            ])
            ->response();
    }

    /**
     * POST /api/v1/mobile/farmer-lands
     * Tambah lahan petani baru.
     */
    public function store(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        $validated = $request->validate([
            'farmer_id'               => ['required', 'integer', 'exists:users,id'],
            'name'                    => ['required', 'string', 'max:255'],
            'address'                 => ['nullable', 'string'],
            'description'             => ['nullable', 'string'],
            'latitude'                => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'               => ['nullable', 'numeric', 'between:-180,180'],
            'area_hectares'           => ['required', 'numeric', 'min:0'],
            'boundary_geojson'        => ['nullable', 'array'],
            'centroid_latitude'       => ['nullable', 'numeric', 'between:-90,90'],
            'centroid_longitude'      => ['nullable', 'numeric', 'between:-180,180'],
            'calculated_area_sqm'     => ['nullable', 'numeric', 'min:0'],
            'calculated_area_hectare' => ['nullable', 'numeric', 'min:0'],
            'plant_count'             => ['nullable', 'integer', 'min:0'],
            'detail_geojson'          => ['nullable', 'array'],
            'variety_id'              => ['nullable', 'exists:clones,id'], // ✅ diperbaiki
            'planting_year'           => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'photos'                  => ['nullable', 'array'],
            'photos.*'                => ['string'],
        ]);

        // Pastikan farmer_id adalah user dengan role farmer
        $farmer = User::farmers()->find($validated['farmer_id']);
        if (! $farmer) {
            return response()->json([
                'success' => false,
                'message' => 'Petani tidak ditemukan atau user bukan ber-role farmer.',
            ], 422);
        }

        // Default status draft
        $validated['status'] = 'draft';

        // Set boundary_updated_at jika boundary_geojson dikirim
        if ($request->has('boundary_geojson')) {
            $validated['boundary_updated_at'] = now();
        }

        $land = FarmerLand::create($validated);

        return (new FarmerLandResource($land->fresh()->load(['farmer', 'variety'])))
            ->additional([
                'success' => true,
                'message' => 'Lahan petani berhasil ditambahkan.',
            ])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/v1/mobile/farmer-lands/by-farmer/{farmerId}
     * Semua lahan milik satu petani.
     */
    public function byFarmer(Request $request, int $farmerId): JsonResponse
    {
        Auth::shouldUse('collector');

        $farmer = User::farmers()
            ->with('role')
            ->find($farmerId);

        if (! $farmer) {
            return response()->json([
                'success' => false,
                'message' => 'Petani tidak ditemukan.',
            ], 404);
        }

        $lands = FarmerLand::query()
            ->where('farmer_id', $farmerId)
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->with(['farmer', 'variety'])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return FarmerLandResource::collection($lands)
            ->additional([
                'success' => true,
                'message' => 'Daftar lahan petani "' . $farmer->name . '" berhasil diambil.',
                'meta'    => [
                    'farmer' => [
                        'id'   => $farmer->id,
                        'name' => $farmer->name,
                    ],
                ],
            ])
            ->response();
    }

    /**
     * GET /api/v1/mobile/farmer-lands/{id}
     * Detail satu lahan.
     */
    public function show(int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $land = FarmerLand::query()
            ->with(['farmer', 'variety'])
            ->withCount(['assignments', 'verifications', 'reports', 'harvests'])
            ->find($id);

        if (! $land) {
            return response()->json([
                'success' => false,
                'message' => 'Lahan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail lahan berhasil diambil.',
            'data'    => new FarmerLandResource($land),
        ]);
    }

    /**
     * PUT /api/v1/mobile/farmer-lands/{id}
     * Update data lahan (hanya saat draft/revision).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $land = FarmerLand::find($id);

        if (! $land) {
            return response()->json([
                'success' => false,
                'message' => 'Lahan tidak ditemukan.',
            ], 404);
        }

        // Hanya boleh update saat draft/revision
        if (! in_array($land->status, ['draft', 'revision'], true)) {
            return response()->json([
                'success' => false,
                'message' => "Lahan berstatus '{$land->status_label}' tidak dapat diubah. " .
                    "Hanya lahan berstatus draft atau revision yang bisa diubah.",
            ], 422);
        }

        $validated = $request->validate([
            'name'                    => ['sometimes', 'string', 'max:255'],
            'address'                 => ['nullable', 'string'],
            'description'             => ['nullable', 'string'],
            'latitude'                => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'               => ['nullable', 'numeric', 'between:-180,180'],
            'area_hectares'           => ['sometimes', 'numeric', 'min:0'],
            'boundary_geojson'        => ['nullable', 'array'],
            'centroid_latitude'       => ['nullable', 'numeric', 'between:-90,90'],
            'centroid_longitude'      => ['nullable', 'numeric', 'between:-180,180'],
            'calculated_area_sqm'     => ['nullable', 'numeric', 'min:0'],
            'calculated_area_hectare' => ['nullable', 'numeric', 'min:0'],
            'plant_count'             => ['nullable', 'integer', 'min:0'],
            'detail_geojson'          => ['nullable', 'array'],
            'variety_id'              => ['nullable', 'exists:clones,id'], // ✅ diperbaiki
            'planting_year'           => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'photos'                  => ['nullable', 'array'],
            'photos.*'                => ['string'],
        ]);

        // Jika boundary_geojson diubah, update boundary_updated_at
        if ($request->has('boundary_geojson')) {
            $validated['boundary_updated_at'] = now();
        }

        $land->update($validated);

        return (new FarmerLandResource($land->fresh()->load(['farmer', 'variety'])))
            ->additional([
                'success' => true,
                'message' => 'Data lahan berhasil diperbarui.',
            ])
            ->response();
    }

    /**
     * POST /api/v1/mobile/farmer-lands/{id}/confirm
     * Collector mengajukan lahan untuk diverifikasi.
     */
    public function confirm(int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $land = FarmerLand::find($id);

        if (! $land) {
            return response()->json([
                'success' => false,
                'message' => 'Lahan tidak ditemukan.',
            ], 404);
        }

        // Hanya boleh konfirmasi dari status ini
        $allowedFrom = ['draft', 'revision', 'rejected'];

        if (! in_array($land->status, $allowedFrom, true)) {
            return response()->json([
                'success' => false,
                'message' => "Lahan berstatus '{$land->status_label}' tidak dapat dikonfirmasi. " .
                    "Status yang diizinkan: " . implode(', ', $allowedFrom) . '.',
            ], 422);
        }

        $land->update([
            'status'       => 'submitted',
            'submitted_at' => now(),
        ]);

        return (new FarmerLandResource($land->fresh()->load(['farmer', 'variety'])))
            ->additional([
                'success' => true,
                'message' => 'Lahan berhasil dikonfirmasi dan diajukan untuk verifikasi.',
            ])
            ->response();
    }

    /**
     * PATCH /api/v1/mobile/farmer-lands/{id}/status
     * Update status lahan (verifikasi, reject, revisi, submit).
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        Auth::shouldUse('collector');

        $validated = $request->validate([
            'status' => ['required', 'string', \Illuminate\Validation\Rule::in(FarmerLand::STATUSES)],
            'notes'  => ['nullable', 'string', 'max:1000'],
        ]);

        $land = FarmerLand::find($id);

        if (! $land) {
            return response()->json([
                'success' => false,
                'message' => 'Lahan tidak ditemukan.',
            ], 404);
        }

        $newStatus = $validated['status'];
        $oldStatus = $land->status;

        // Validasi transisi status
        $allowedTransitions = [
            'draft'     => ['submitted'],
            'submitted' => ['verified', 'rejected', 'revision'],
            'rejected'  => ['submitted'],
            'revision'  => ['submitted'],
            'verified'  => [], // final
        ];

        if (! in_array($newStatus, $allowedTransitions[$oldStatus] ?? [], true)) {
            return response()->json([
                'success' => false,
                'message' => "Transisi status dari '{$oldStatus}' ke '{$newStatus}' tidak diizinkan.",
            ], 422);
        }

        $data = ['status' => $newStatus];

        // Set submitted_at saat masuk submitted
        if ($newStatus === 'submitted') {
            $data['submitted_at'] = now();
        }

        $land->update($data);

        // Simpan catatan verifikasi ke tabel land_verifications
        if (! empty($validated['notes']) && in_array($newStatus, ['verified', 'rejected', 'revision'], true)) {
            \App\Models\LandVerification::create([
                'land_id'      => $land->id,
                'status'       => $newStatus,
                'notes'        => $validated['notes'],
                'collector_id' => auth('collector')->id(),
            ]);
        }

        return (new FarmerLandResource($land->fresh()->load(['farmer', 'variety'])))
            ->additional([
                'success' => true,
                'message' => "Status lahan berhasil diubah dari '{$oldStatus}' ke '{$newStatus}'.",
            ])
            ->response();
    }

    /**
     * GET /api/v1/mobile/farmer-lands/stats
     * Ringkasan total status lahan: verified, pending, rejected (dan opsional status lain).
     */
    public function stats(Request $request): JsonResponse
    {
        Auth::shouldUse('collector');

        // Query dasar dengan filter opsional jika dibutuhkan
        $baseQuery = FarmerLand::query()
            ->when($request->filled('farmer_id'), fn($q) => $q->where('farmer_id', $request->farmer_id))
            ->when($request->filled('variety_id'), fn($q) => $q->where('variety_id', $request->variety_id));

        // Hitung jumlah per status dalam 1 query (lebih efisien daripada 3x count)
        $counts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pendingCount   = ($counts['draft'] ?? 0) + ($counts['submitted'] ?? 0);
        $verifiedCount  = $counts['verified'] ?? 0;
        $rejectedCount  = $counts['rejected'] ?? 0;
        $revisionCount  = $counts['revision'] ?? 0;
        $totalLands     = $counts->sum();

        return response()->json([
            'success' => true,
            'message' => 'Statistik status lahan berhasil diambil.',
            'data'    => [
                'total_lands'     => $totalLands,
                'total_verified'  => $verifiedCount,
                'total_pending'   => $pendingCount,
                'total_rejected'  => $rejectedCount,
                'total_revision'  => $revisionCount,
                'breakdown'       => [
                    'draft'     => $counts['draft'] ?? 0,
                    'submitted' => $counts['submitted'] ?? 0,
                    'verified'  => $verifiedCount,
                    'rejected'  => $rejectedCount,
                    'revision'  => $revisionCount,
                ],
            ],
        ]);
    }
}
