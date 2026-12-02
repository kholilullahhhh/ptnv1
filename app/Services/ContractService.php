<?php

namespace App\Services;

use App\Models\Contract;
use App\Repositories\ContractRepository;

class ContractService extends BaseService
{
    public function __construct(ContractRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function create(array $data)
    {
        $data['code'] = $data['code'] ?? $this->generateCode();
        $data['status'] = $data['status'] ?? 'draft';
        $data['total_value'] = $data['total_value'] ?? ((float) $data['quantity_kg'] * (float) $data['unit_price']);
        $data['fulfilled_quantity_kg'] = $data['fulfilled_quantity_kg'] ?? 0;
        return parent::create($data);
    }

    public function visible()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        $q = Contract::with(['buyer', 'seller', 'commodity', 'grade'])->latest();
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $q->where(fn ($qq) => $qq->where('seller_id', $user->id)->orWhere('buyer_id', $user->id));
        }
        return $q->get();
    }

    public function assertParty(Contract $contract): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        if (in_array($slug, ['super-admin', 'admin'], true)) return;
        abort_unless(in_array($user->id, [$contract->seller_id, $contract->buyer_id], true), 403);
    }

    private function generateCode(): string
    {
        $base = 'CTR-' . now()->format('Ymd') . '-';
        $n = Contract::withTrashed()->where('code', 'like', $base . '%')->count() + 1;
        return $base . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
