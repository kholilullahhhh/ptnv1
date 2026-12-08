<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\FarmerProfileRequest;
use App\Http\Resources\Web\FarmerProfileResource;
use App\Models\FarmerProfile;
use App\Models\Role;
use App\Models\User;
use App\Services\FarmerProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FarmerProfileController extends Controller
{
    public function __construct(
        protected FarmerProfileService $service
    ) {}

    /**
     * Menampilkan daftar profil petani.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $farmers = $this->service->getPaginated($request->all());

        return FarmerProfileResource::collection($farmers)
            ->additional([
                'success' => true,
                'message' => 'Daftar profil petani berhasil diambil',
            ]);
    }

    /**
     * Menampilkan daftar user farmer yang belum memiliki profil.
     */
    public function create(): JsonResponse
    {
        $users = $this->availableUsers();

        return response()->json([
            'success' => true,
            'message' => 'Data user yang tersedia berhasil diambil',
            'data' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ];
            })->values(),
        ]);
    }

    /**
     * Menyimpan profil petani baru.
     */
    public function store(FarmerProfileRequest $request): JsonResponse
    {
        $farmer = $this->service->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profil petani berhasil ditambahkan',
            'data' => $farmer instanceof FarmerProfile
                ? new FarmerProfileResource($farmer)
                : null,
        ], 201);
    }

    /**
     * Menampilkan detail profil petani untuk kebutuhan edit.
     */
    public function edit(int $id): JsonResponse
    {
        $farmer = $this->service->find($id);

        return response()->json([
            'success' => true,
            'message' => 'Data profil petani berhasil diambil',
            'data' => new FarmerProfileResource($farmer),
        ]);
    }

    /**
     * Memperbarui profil petani.
     */
    public function update(
        FarmerProfileRequest $request,
        int $id
    ): JsonResponse {
        $this->service->update($id, $request->validated());

        $farmer = $this->service->find($id);

        return response()->json([
            'success' => true,
            'message' => 'Profil petani berhasil diperbarui',
            'data' => new FarmerProfileResource($farmer),
        ]);
    }

    /**
     * Menghapus profil petani.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Profil petani berhasil dihapus',
                'data' => null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus profil petani: ' . $e->getMessage(),
                'data' => null,
            ], 422);
        }
    }

    /**
     * User dengan role farmer yang belum memiliki profil.
     */
    private function availableUsers()
    {
        $linkedUserIds = FarmerProfile::withTrashed()->pluck('user_id');

        $farmerRole = Role::where('slug', 'farmer')->first();

        if (! $farmerRole) {
            return collect();
        }

        return User::where('role_id', $farmerRole->id)
            ->whereNotIn('id', $linkedUserIds)
            ->get();
    }
}
