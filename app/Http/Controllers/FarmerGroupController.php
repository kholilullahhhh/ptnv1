<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\FarmerGroupRequest;
use App\Models\FarmerGroup;
use App\Models\FarmerProfile;
use App\Services\FarmerGroupService;
use Illuminate\Http\Request;

class FarmerGroupController extends Controller
{
    public function __construct(
        protected FarmerGroupService $service
    ) {}

    public function index(Request $request)
    {
        $groups = $this->service->getPaginated($request->all());

        return view('pages.farmer-groups.index', compact('groups'));
    }

    public function show(int $id)
    {
        $group = FarmerGroup::with(['leader', 'profiles.user'])
            ->withCount('profiles')
            ->findOrFail($id);

        // Petani hanya boleh melihat kelompoknya sendiri.
        $user = auth()->user();
        if (($user->role->slug ?? '') === 'farmer') {
            $ownGroupId = FarmerProfile::where('user_id', $user->id)->value('farmer_group_id');
            abort_unless((int) $ownGroupId === $group->id, 403, 'Anda hanya dapat melihat kelompok Anda sendiri.');
        }

        $members = $group->profiles
            ->sortBy(fn ($profile) => $profile->user->name ?? '')
            ->values();

        return view('pages.farmer-groups.show', compact('group', 'members'));
    }

    public function create()
    {
        $leaders = $this->availableLeaders();

        return view('pages.farmer-groups.create', compact('leaders'));
    }

    public function store(FarmerGroupRequest $request)
    {
        $this->service->create($request->validated());

        return redirect()->route('farmer-groups.index')->with('success', 'Kelompok petani berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $group = $this->service->find($id);
        $leaders = $this->availableLeaders($group->id);

        return view('pages.farmer-groups.edit', compact('group', 'leaders'));
    }

    public function update(FarmerGroupRequest $request, int $id)
    {
        $this->service->update($id, $request->validated());

        return redirect()->route('farmer-groups.index')->with('success', 'Kelompok petani berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $group = FarmerGroup::withCount('profiles')->findOrFail($id);

        if ($group->profiles_count > 0) {
            $message = "Kelompok \"{$group->name}\" masih memiliki {$group->profiles_count} anggota. Pindahkan anggotanya terlebih dahulu.";

            if (request()->wantsJson()) {
                return ResponseHelper::error($message);
            }

            return redirect()->back()->with('error', $message);
        }

        try {
            $group->delete();

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Kelompok petani berhasil dihapus');
            }

            return redirect()->route('farmer-groups.index')->with('success', 'Kelompok petani berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus kelompok petani: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus kelompok petani');
        }
    }

    /**
     * User role farmer yang belum menjadi ketua kelompok lain.
     */
    private function availableLeaders(?int $currentGroupId = null)
    {
        $takenLeaderIds = FarmerGroup::query()
            ->whereNotNull('leader_user_id')
            ->when($currentGroupId, fn ($query) => $query->whereKeyNot($currentGroupId))
            ->pluck('leader_user_id');

        return \App\Models\User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', 'farmer'))
            ->when($takenLeaderIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $takenLeaderIds))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
