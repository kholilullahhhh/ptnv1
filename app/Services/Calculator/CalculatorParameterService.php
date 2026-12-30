<?php

namespace App\Services\Calculator;

use App\Contracts\Repositories\CalculatorParameterRepository;
use App\Models\CalculatorParameter;
use Illuminate\Support\Facades\DB;

class CalculatorParameterService
{
    public function __construct(protected CalculatorParameterRepository $repository) {}

    public function getPaginated(array $request)
    {
        return $this->repository->paginated($request);
    }

    public function find(int $id): CalculatorParameter
    {
        return CalculatorParameter::withCount('versions')->findOrFail($id);
    }

    public function activeGrouped()
    {
        return $this->repository->activeCollection()->groupBy('category');
    }

    public function create(array $data): CalculatorParameter
    {
        $payload = $this->normalize($data);
        $payload['code'] = $data['code'];
        $payload['value_type'] = $data['value_type'] ?? 'decimal';
        $payload['sort_order'] = $data['sort_order'] ?? 0;
        $payload['is_active'] = $data['is_active'] ?? true;
        $payload['basis'] = $data['basis'] ?? 'value';

        return CalculatorParameter::create($payload);
    }

    public function update(int $id, array $data): CalculatorParameter
    {
        $parameter = CalculatorParameter::findOrFail($id);
        $payload = $this->normalize($data);
        if (empty($data['is_active'])) {
            $payload['is_active'] = false;
        }
        $parameter->update($payload);

        return $parameter->refresh();
    }

    protected function normalize(array $data): array
    {
        $keys = ['name', 'category', 'basis', 'unit', 'value_type', 'current_value', 'source', 'effective_date', 'sort_order', 'notes'];
        $payload = array_intersect_key($data, array_flip($keys));
        if (array_key_exists('is_active', $data)) {
            $payload['is_active'] = (bool) $data['is_active'];
        }

        return $payload;
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id) {
            $parameter = CalculatorParameter::findOrFail($id);
            if ($parameter->versions()->exists()) {
                // Riwayat versi bersifat audit; nonaktifkan alih-alih menghapus bila sudah berversi.
                $parameter->update(['is_active' => false]);
                return;
            }
            $parameter->delete();
        });
    }

    public function versions(int $id)
    {
        return CalculatorParameter::findOrFail($id)->versions()->with('changedBy')->get();
    }
}
