<?php

namespace App\Services;

use App\Models\Transaction;
use App\Repositories\TransactionRepository;

class TransactionService extends BaseService
{
    public function __construct(TransactionRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function visible()
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        $q = Transaction::with(['seller', 'buyer', 'offer', 'items.lot'])->latest('transacted_at');
        if (! in_array($slug, ['super-admin', 'admin'], true)) {
            $q->where(fn ($qq) => $qq->where('seller_id', $user->id)->orWhere('buyer_id', $user->id));
        }
        return $q->get();
    }

    public function assertParty(Transaction $tx): void
    {
        $user = auth()->user();
        $slug = $user->role->slug ?? '';
        if (in_array($slug, ['super-admin', 'admin'], true)) return;
        abort_unless(in_array($user->id, [$tx->seller_id, $tx->buyer_id], true), 403);
    }
}
