<?php

namespace App\Http\Controllers;

use App\Exports\ReportSummaryExport;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(protected ReportService $service) {}

    public function index()
    {
        $user = auth()->user();
        $summary = $this->service->summary($user);
        $transactions = $this->service->recentTransactions($user);
        $payments = $this->service->recentPayments($user);

        return view('pages.reports.index', compact('summary', 'transactions', 'payments'));
    }

    public function exportExcel()
    {
        $user = auth()->user();
        $summary = $this->service->summary($user);
        return Excel::download(new ReportSummaryExport($summary, $user), 'laporan-ringkasan-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $user = auth()->user();
        $summary = $this->service->summary($user);
        $transactions = $this->service->recentTransactions($user, 20);
        $payments = $this->service->recentPayments($user, 20);
        $pdf = Pdf::loadView('pages.reports.pdf', compact('summary', 'transactions', 'payments', 'user'));
        return $pdf->download('laporan-ringkasan-' . date('Y-m-d') . '.pdf');
    }
}
