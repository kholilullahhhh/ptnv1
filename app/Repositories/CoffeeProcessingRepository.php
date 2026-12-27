<?php

namespace App\Repositories;

use App\Contracts\Repositories\CoffeeProcessingRepository as Contract;
use App\Models\CoffeeProcessing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CoffeeProcessingRepository extends BaseRepository implements Contract
{
    public function __construct(CoffeeProcessing $model)
    {
        parent::__construct($model);
    }

    public function paginated(array $request): LengthAwarePaginator
    {
        $perPage = max(15, (int) ($request['per_page'] ?? 15));
        $search = $request['search'] ?? null;

        $query = $this->model
            ->with(['processor', 'sourceLot', 'outputLot', 'cooperative', 'qcGrade'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('code', 'like', '%' . $search . '%')
                        ->orWhere('process_type', 'like', '%' . $search . '%')
                        ->orWhereHas('processor', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
                        ->orWhereHas('sourceLot', fn ($q) => $q->where('code', 'like', '%' . $search . '%'))
                        ->orWhereHas('outputLot', fn ($q) => $q->where('code', 'like', '%' . $search . '%'));
                });
            })
            ->latest('id');

        $user = auth()->user();
        $slug = $user->role->slug ?? '';

        if (! in_array($slug, ['super-admin', 'admin', 'cooperative'], true)) {
            $query->where('processor_id', $user->id);
        }

        return $query->paginate($perPage);
    }
}
