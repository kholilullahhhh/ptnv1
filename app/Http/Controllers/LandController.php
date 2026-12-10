<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\LandSurveyRequest;
use App\Models\ActivityLog;
use App\Models\CoffeeVariety;
use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Models\Role;
use App\Models\User;
use App\Services\LandService;
use App\Services\VerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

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

        $varieties = CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        // Petani memakai form ringkas; admin/collector memakai form lengkap.
        $simple = $slug === 'farmer';

        return view('pages.lands.create', compact('farmers', 'varieties', 'simple'));
    }

    public function store(\App\Http\Requests\LandRequest $request)
    {
        $data = $request->validated();
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        // Farmer selalu membuat lahan untuk dirinya sendiri
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $data['farmer_id'] = $user->id;
        }

        if ($request->hasFile('photos')) {
            $data['photos'] = $this->uploadPhotos($request->file('photos'));
        }

        // Lahan yang diinput petani langsung masuk antrean collector.
        $land = $this->service->create($data, $slug === 'farmer' ? 'submitted' : null);

        $message = $land->status === 'submitted'
            ? 'Lahan berhasil dikirim. Collector akan melengkapi data dan memverifikasinya.'
            : 'Lahan berhasil ditambahkan — ajukan untuk verifikasi.';

        return redirect()->route('lands.index')->with('success', $message);
    }

    public function show(int $id)
    {
        $land = FarmerLand::with([
            'farmer', 'variety', 'completedBy', 'verifications.collector', 'reports.collector',
            'assignments.collector', 'harvests',
        ])->findOrFail($id);

        $this->service->authorizeView($land);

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
            'activityLogs'
        ));
    }

    public function edit(int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertCanEdit($land);

        $varieties = CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        $simple = (auth()->user()->role->slug ?? '') === 'farmer';

        return view('pages.lands.edit', compact('land', 'varieties', 'simple'));
    }

    public function update(\App\Http\Requests\LandRequest $request, int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertCanEdit($land);

        $data = $request->validated();
        unset($data['farmer_id']);

        if ($request->hasFile('photos')) {
            $data['photos'] = array_merge($land->photos ?? [], $this->uploadPhotos($request->file('photos')));
        } elseif (isset($data['remove_photos'])) {
            unset($data['remove_photos']);
        }

        $slug = auth()->user()->role->slug ?? '';

        if ($slug === 'farmer') {
            $this->service->updateByFarmer($land, $data);

            return redirect()->route('lands.index')
                ->with('success', 'Data lahan tersimpan dan dikirim ke collector untuk diverifikasi.');
        }

        $this->service->update($land->id, $data);

        if ($slug === 'collector') {
            return redirect()->route('lands.survey', $land->id)
                ->with('success', 'Data lahan tersimpan. Lanjutkan pencatatan hasil verifikasi.');
        }

        return redirect()->route('lands.index')->with('success', 'Lahan berhasil diperbarui');
    }

    /**
     * Form gabungan collector: lengkapi data lahan + catat verifikasi.
     * Membuka halaman ini otomatis mengambil tugas dari antrean.
     */
    public function survey(FarmerLand $land)
    {
        $this->service->assertCanSurvey($land);

        $varieties = CoffeeVariety::where('is_active', true)->with('commodity')->orderBy('name')->get();

        return view('pages.lands.survey', compact('land', 'varieties'));
    }

    public function completeSurvey(LandSurveyRequest $request, FarmerLand $land)
    {
        $this->service->assertCanSurvey($land);

        $data = $request->validated();

        $verificationKeys = [
            'action', 'report', 'checked_area', 'verified_area',
            'coffee_type_observed', 'plant_condition', 'condition_report', 'notes',
        ];

        $verification = Arr::only($data, $verificationKeys);
        $landData = Arr::except($data, array_merge($verificationKeys, ['verification_photos']));

        if ($request->hasFile('photos')) {
            $landData['photos'] = array_merge($land->photos ?? [], $this->uploadPhotos($request->file('photos')));
        }

        if ($request->hasFile('verification_photos')) {
            $verification['photos'] = $this->uploadPhotos($request->file('verification_photos'), 'verifications');
        }

        $verification['land_id'] = $land->id;

        DB::transaction(function () use ($land, $landData, $verification) {
            $this->service->update($land->id, $landData);
            app(VerificationService::class)->verify($verification);

            // Data dianggap tuntas hanya jika collector menyetujui lahan.
            if ($verification['action'] === 'approve') {
                $this->service->markCompleted($land, auth()->id());
            }
        });

        return redirect()->route('lands.index')
            ->with('success', 'Data lahan dilengkapi dan hasil verifikasi tersimpan.');
    }

    public function destroy(int $id)
    {
        $land = FarmerLand::findOrFail($id);
        $this->service->assertOwner($land);

        // Petani tidak boleh menghapus lahan yang sedang disurvei collector.
        if ((auth()->user()->role->slug ?? '') === 'farmer') {
            abort_if(
                $land->hasActiveAssignment(),
                403,
                'Lahan sedang diperiksa collector dan tidak dapat dihapus.'
            );
        }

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

    private function uploadPhotos(array $files, string $folder = 'lands'): array
    {
        $service = app(\App\Services\FileUploadService::class);
        $paths = [];

        foreach ($files as $file) {
            $paths[] = $service->upload($file, $folder)->path;
        }

        return $paths;
    }
}
