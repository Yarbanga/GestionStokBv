<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reportService): View
    {
        return view('dashboard', [
            'summary' => $reportService->dashboardSummary(),
            'financial' => $reportService->financialSummary(Carbon::now()->startOfMonth(), Carbon::now()),
        ]);
    }
}
