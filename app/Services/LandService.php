<?php

namespace App\Services;

use App\Models\FarmerLand;
use App\Repositories\FarmerLandRepository;
use Illuminate\Support\Facades\DB;

class LandService extends BaseService
{
    public function __construct(FarmerLandRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Buat lahan baru — selalu berstatus draft.
     */
    public function create(array $data)
    {
        $data['status'] = 'draft';
        $data['submitted_at'] = null;

        return parent::create($data);
    }

    /**
     * Update lahan — hanya boleh selama belum diverifikasi.
     */
    public function update(int $id, array $data)
    {
        $land = $this->find($id);

        abort_if(in_array($land->status, ['verified'], true), 403, 'Lahan terverifikasi tidak dapat diubah.');

        unset($data['status'], $data['submitted_at']);

        return parent::update($id, $data);
    }

    /**
     * Petani mengajukan lahan untuk verifikasi (W1: draft|rejected|revision → submitted).
     */
    public function submit(int $id): FarmerLand
    {
        $land = $this->find($id);

        $this->assertOwner($land);

        abort_unless(
            in_array($land->status, ['draft', 'rejected', 'revision'], true),
            403,
            'Hanya lahan berstatus draft, ditolak, atau revisi yang dapat diajukan.'
        );

        DB::transaction(function () use ($land) {
            $land->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);
            $land->logCustomActivity('submitted', "Lahan '{$land->name}' diajukan untuk verifikasi");
        });

        return $land->refresh();
    }

    /**
     * Ownership: farmer hanya boleh menyentuh lahan miliknya sendiri.
     * Admin/super-admin lolos.
     */
    public function assertOwner(FarmerLand $land): void
    {
        $user = auth()->user();

        if (! $user) {
            abort(403);
        }

        $slug = $user->role->slug ?? '';

        if (in_array($slug, ['super-admin', 'admin'], true)) {
            return;
        }

        if ($land->farmer_id !== $user->id) {
            abort(403, 'Anda hanya dapat mengelola lahan milik Anda sendiri.');
        }
    }
}
