<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Http\Controllers\Controller;
use App\Http\Resources\Web\PublicLandingResource;
use App\Services\PublicLandingService;

class PublicLandingController extends Controller
{
    public function __construct(
        protected PublicLandingService $service
    ) {}

    /**
     * Public home page
     */
    public function home()
    {
        $data = array_merge(
            $this->service->authContext(),
            $this->service->homeData()
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman home berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * About page
     */
    public function about()
    {
        $data = array_merge(
            $this->service->authContext(),
            [
                'problems' => config('public-content.about.problems', []),
                'values' => config('public-content.about.values', []),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman about berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * Pricing page
     */
    public function pricing()
    {
        $data = array_merge(
            $this->service->authContext(),
            $this->service->pricingData(),
            [
                'concepts' => config('public-content.pricing.concepts', []),
                'factors' => config('public-content.pricing.factors', []),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman pricing berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * Ecosystem page
     */
    public function ecosystem()
    {
        $data = array_merge(
            $this->service->authContext(),
            [
                'roles' => config('public-content.ecosystem.roles', []),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman ecosystem berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * Workflow page
     */
    public function workflow()
    {
        $data = array_merge(
            $this->service->authContext(),
            [
                'phases' => config('public-content.workflow.phases', []),
                'steps' => config('public-content.workflow.steps', []),
                'note' => config('public-content.workflow.note'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman workflow berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * Traceability page
     */
    public function traceability()
    {
        $data = array_merge(
            $this->service->authContext(),
            $this->service->traceabilityData(),
            [
                'pillars' => config('public-content.traceability.pillars', []),
                'stages' => config('public-content.traceability.stages', []),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman traceability berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * FAQ page
     */
    public function faq()
    {
        $categories = config('public-content.faq.categories', []);
        $faqs = config('public-content.faq.items', []);

        $data = array_merge(
            $this->service->authContext(),
            [
                'categories' => $categories,
                'faqs' => $faqs,
                'contactEmail' => get_setting('contact_email'),
                'contactPhone' => get_setting('contact_phone'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Data halaman FAQ berhasil diambil!',
            'data' => new PublicLandingResource($data),
        ]);
    }

    /**
     * Sitemap
     */
    public function sitemap()
    {
        $pages = collect(config('public-content.navigation', []))
            ->map(fn (array $item) => [
                'loc' => route($item['route']),
                'lastmod' => now()->toDateString(),
            ])
            ->values();

        return response()
            ->json([
                'success' => true,
                'message' => 'Sitemap berhasil diambil!',
                'data' => $pages,
            ]);
    }
}
