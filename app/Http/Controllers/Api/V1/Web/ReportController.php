<?php

namespace App\Http\Controllers\Api\V1\Web;

use App\Exports\ReportSummaryExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\Web\ReportResource;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(protected ReportService $service) {}

    /**
     * GET /api/v1/web/reports
     * Ringkasan, transaksi terbaru, dan pembayaran terbaru
     * (cakupan data mengikuti role user, ditangani ReportService).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        return (new ReportResource(
            $this->service->summary($user),
            $this->service->recentTransactions($user),
            $this->service->recentPayments($user)
        ))
            ->additional(['success' => true])
            ->response();
    }

    /**
     * GET /api/v1/web/reports/export/excel
     * Mengunduh file .xlsx.
     */
    public function exportExcel(Request $request): BinaryFileResponse|Response
    {
        $user = $request->user();
        $summary = $this->service->summary($user);

        return Excel::download(
            new ReportSummaryExport($summary, $user),
            'laporan-ringkasan-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * GET /api/v1/web/reports/export/pdf
     * Mengunduh file .pdf.
     */
    public function exportPdf(Request $request): Response
    {
        $user = $request->user();
        $summary = $this->service->summary($user);
        $transactions = $this->service->recentTransactions($user, 20);
        $payments = $this->service->recentPayments($user, 20);

        $pdf = Pdf::loadView('pages.reports.pdf', compact('summary', 'transactions', 'payments', 'user'));

        return $pdf->download('laporan-ringkasan-' . date('Y-m-d') . '.pdf');
    }
}