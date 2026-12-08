<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\ActivityLog;
use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Models\Role;
use App\Models\User;
use App\Services\LandService;
use Illuminate\Http\Request;

class LandController extends Controller
{
    public function __construct(
        protected LandService $service
    ) {}

    /**
     * Farmer melihat lahan sendiri; admin semua; collector yang ditugaskan;
     * kelompok/koperasi hanya lahan terverifikasi.
     */
    public function index(Request $request)
    {
        $lands = $this->service->getPaginated($request->all());
        $mapLands = $this->service->mapCollection($lands->getCollection());

        return view('pages.lands.index', compact('lands', 'mapLands'));
    }

    public function create()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            $farmers = User::where('role_id', Role::where('slug', 'farmer')->pluck('id'))->orderBy('name')->get();
        } else {
            $farmers = collect([$user]);
        }

        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        return view('pages.lands.create', compact('farmers', 'varieties'));
    }

    public function store(\App\Http\Requests\LandRequest $request)
    {
        $data = $request->validated();
        $user = auth()->user();

        // Farmer selalu membuat lahan untuk dirinya sendiri
        if (($user->role->slug ?? '') !== 'super-admin' && ($user->role->slug ?? '') !== 'admin') {
            $data['farmer_id'] = $user->id;
        }

        if ($request->hasFile('photos')) {
            $data['photos'] = $this->uploadPhotos($request->file('photos'));
        }

        $this->service->create($data);

        return redirect()->route('lands.index')->with('success', 'Lahan berhasil ditambahkan — ajukan untuk verifikasi.');
    }

    public function show(int $id)
    {
        $land = FarmerLand::with([
            'farmer', 'variety', 'verifications.collector', 'reports.collector',
            'assignments.collector', 'harvests',
        ])->findOrFail($id);

        $this->service->authorizeView($land);

        $role = auth()->user()->role->slug ?? '';
        $isAssignedCollector = $role === 'collector'
            && $this->service->isAssignedCollector($land, auth()->id());

        $activityLogs = ActivityLog::with('user')
            ->where('subject_type', FarmerLand::class)
            ->where('subject_id', $land->id)
            ->latest()
            ->limit(25)
            ->get();

        $mapData = $this->service->mapData($land);

        return view('pages.lands.show', compact(
            'land',
            'mapData',
            'activityLogs',
            'isAssignedCollector'
        ));
    }

    public function edit(int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        $varieties = \App\Models\CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        return view('pages.lands.edit', compact('land', 'varieties'));
    }

    public function update(\App\Http\Requests\LandRequest $request, int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        $data = $request->validated();
        unset($data['farmer_id']);

        if ($request->hasFile('photos')) {
            $data['photos'] = array_merge($land->photos ?? [], $this->uploadPhotos($request->file('photos')));
        } elseif (isset($data['remove_photos'])) {
            unset($data['remove_photos']);
        }

        $this->service->update($id, $data);

        return redirect()->route('lands.index')->with('success', 'Lahan berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        try {
            $this->service->delete($id);

            if (request()->wantsJson()) {
                return ResponseHelper::success(null, 'Lahan berhasil dihapus');
            }

            return redirect()->route('lands.index')->with('success', 'Lahan berhasil dihapus');
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return ResponseHelper::error('Gagal menghapus lahan: ' . $e->getMessage());
            }

            return redirect()->back()->with('error', 'Gagal menghapus lahan');
        }
    }

    /**
     * Ajukan lahan untuk verifikasi (W1).
     */
    public function submit(int $id)
    {
        $this->service->submit($id);

        return redirect()->route('lands.index')->with('success', 'Lahan diajukan untuk verifikasi');
    }

    private function uploadPhotos(array $files): array
    {
        $service = app(\App\Services\FileUploadService::class);
        $paths = [];

        foreach ($files as $file) {
            $paths[] = $service->upload($file, 'lands')->path;
        }

        return $paths;
    }
}
