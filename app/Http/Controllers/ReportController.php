<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService): View
    {
        $from = Carbon::parse($request->input('from', now()->startOfMonth()->toDateString()));
        $to = Carbon::parse($request->input('to', now()->toDateString()));

        $financial = $reportService->financialSummary($from, $to);
        $topProducts = $reportService->topSellingProducts($from, $to, 10);

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'financial' => $financial,
            'topProducts' => $topProducts,
        ]);
    }
}
