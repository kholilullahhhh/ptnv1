<?php

namespace App\Http\Controllers;

use App\Models\CollectorAssignment;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use App\Services\VerificationService;

class VerificationController extends Controller
{
    public function __construct(
        protected VerificationService $service
    ) {}

    /**
     * Admin: semua histori. Collector: miliknya. Petani: lahan miliknya sendiri.
     */
    public function index()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        $query = LandVerification::with(['land.farmer', 'collector'])->latest('verified_at');

        if ($slug === 'collector') {
            $query->where('collector_id', $user->id);
        } elseif ($slug === 'farmer') {
            $query->whereHas('land', fn ($q) => $q->where('farmer_id', $user->id));
        }

        $verifications = $query->get();

        return view('pages.verifications.index', compact('verifications'));
    }

    /**
     * Form survei: hanya collector dengan penugasan aktif.
     */
    public function create()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if ($slug === 'collector') {
            $lands = FarmerLand::whereIn('id', CollectorAssignment::where('collector_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress'])
                ->pluck('land_id'))
                ->with('farmer')
                ->get();
        } else {
            // Admin dapat memverifikasi lahan submitted mana pun
            $lands = FarmerLand::where('status', 'submitted')->with('farmer')->get();
        }

        return view('pages.verifications.create', compact('lands'));
    }

    public function store(\App\Http\Requests\VerificationRequest $request)
    {
        $this->service->verify($request->validated());

        return redirect()->route('verifications.index')->with('success', 'Hasil verifikasi tersimpan');
    }
}
