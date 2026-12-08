<?php

namespace App\Http\Controllers;

use App\Services\PublicLandingService;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class PublicLandingController extends Controller
{
    public function __construct(protected PublicLandingService $service)
    {
    }

    public function home()
    {
        return view('pages.public.home', array_merge(
            $this->service->authContext(),
            $this->service->homeData()
        ));
    }

    public function about()
    {
        return view('pages.public.about', array_merge(
            $this->service->authContext(),
            [
                'problems' => config('public-content.about.problems', []),
                'values' => config('public-content.about.values', []),
            ]
        ));
    }

    public function pricing()
    {
        return view('pages.public.pricing', array_merge(
            $this->service->authContext(),
            $this->service->pricingData(),
            [
                'concepts' => config('public-content.pricing.concepts', []),
                'factors' => config('public-content.pricing.factors', []),
            ]
        ));
    }

    /**
     * Endpoint JSON riwayat harga acuan untuk grafik publik.
     */
    public function priceHistory(Request $request)
    {
        return ResponseHelper::success(
            $this->service->priceHistoryData((string) $request->query('range', '1m'))
        );
    }

    /**
     * Endpoint JSON kurs USD → IDR terkini untuk konversi harga publik.
     */
    public function exchangeRate()
    {
        return ResponseHelper::success($this->service->usdIdrRate());
    }

    public function ecosystem()
    {
        return view('pages.public.ecosystem', array_merge(
            $this->service->authContext(),
            [
                'roles' => config('public-content.ecosystem.roles', []),
            ]
        ));
    }

    public function workflow()
    {
        return view('pages.public.workflow', array_merge(
            $this->service->authContext(),
            [
                'phases' => config('public-content.workflow.phases', []),
                'steps' => config('public-content.workflow.steps', []),
                'note' => config('public-content.workflow.note'),
            ]
        ));
    }

    public function traceability()
    {
        return view('pages.public.traceability', array_merge(
            $this->service->authContext(),
            $this->service->traceabilityData(),
            [
                'pillars' => config('public-content.traceability.pillars', []),
                'stages' => config('public-content.traceability.stages', []),
            ]
        ));
    }

    public function faq()
    {
        $categories = config('public-content.faq.categories', []);
        $faqs = config('public-content.faq.items', []);

        return view('pages.public.faq', array_merge(
            $this->service->authContext(),
            [
                'categories' => $categories,
                'faqs' => $faqs,
                'contactEmail' => get_setting('contact_email'),
                'contactPhone' => get_setting('contact_phone'),
            ]
        ));
    }

    public function sitemap()
    {
        $pages = collect(config('public-content.navigation', []))
            ->map(fn (array $item) => [
                'loc' => route($item['route']),
                'lastmod' => now()->toDateString(),
            ])
            ->values();

        return response()
            ->view('pages.public.sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
