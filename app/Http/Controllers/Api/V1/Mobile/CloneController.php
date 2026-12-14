<?php

namespace App\Http\Controllers\Api\V1\Mobile;

use App\Http\Controllers\Controller;
use App\Models\CoffeeVariety;
use Illuminate\Http\JsonResponse;

class CloneController extends Controller
{
    /**
     * GET /api/v1/mobile/clones — daftar klon aktif untuk form survei collector.
     */
    public function index(): JsonResponse
    {
        $clones = CoffeeVariety::where('is_active', true)
            ->with('commodity:id,name,slug')
            ->orderBy('klon')
            ->get(['id', 'commodity_id', 'klon', 'slug']);

        return response()->json([
            'success' => true,
            'message' => 'Daftar klon berhasil diambil.',
            'data' => $clones->map(fn ($clone) => [
                'id' => $clone->id,
                'klon' => $clone->klon,
                'name' => $clone->klon,
                'commodity_id' => $clone->commodity_id,
                'commodity' => $clone->commodity ? [
                    'id' => $clone->commodity->id,
                    'name' => $clone->commodity->name,
                ] : null,
            ])->values(),
        ]);
    }
}
