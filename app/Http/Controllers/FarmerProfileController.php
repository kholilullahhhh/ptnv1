<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\FarmerProfileRequest;
use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Models\Role;
use App\Models\User;
use App\Services\FarmerProfileService;
use Illuminate\Http\Request;

class FarmerProfileController extends Controller
{
    public function __construct(
        protected FarmerProfileService $service
    ) {}

    public function index(Request $request)
    {
        $farmers = $this->service->getPaginated($request->all());

        $groups = FarmerGroup::active()->orderBy('name')->get(['id', 'name']);

        // Petani hanya mendapat opsi kelompoknya sendiri pada filter.
        if ((auth()->user()->role->slug ?? '') === 'farmer') {
            $ownGroupId = FarmerProfile::where('user_id', auth()->id())->value('farmer_group_id');
            $groups = $groups->where('id', $ownGroupId)->values();
        }

        return view('pages.farmers.index', compact('farmers', 'groups'));
    }

    public function create()
    {
        $users = $this->availableUsers();
        $groups = FarmerGroup::active()->with('leader:id,name')->orderBy('name')->get();

        return view('pages.farmers.create', compact('users', 'groups'));
    }

    public function store(FarmerProfileRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('farmers.index')->with('success', 'Profil petani berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $farmer = $this->service->find($id);
        $groups = FarmerGroup::with('leader:id,name')->orderBy('name')->get();

        return view('pages.farmers.edit', compact('farmer', 'groups'));
    }

    public function update(FarmerProfileRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('farmers.index')->with('success', 'Profil petani berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Profil petani berhasil dihapus');
            }

            return redirect()->route('farmers.index')->with('success', 'Profil petani berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus profil petani: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus profil petani');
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
