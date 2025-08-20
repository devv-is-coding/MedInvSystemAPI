<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function __construct(protected ReportService $reports) {}

    public function currentStockByID(Request $request)
    {
        $stockId = $request->input('stock_id');

        return response()->json(
            $this->reports->getCurrentStockById($stockId)
        );
    }


    public function currentTotalStocks()
    {
        return response()->json($this->reports->getCurrentTotalStocks());
    }

    public function totalStocks()
    {
        return response()->json($this->reports->getTotalStocks());
    }

    public function daily(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        return response()->json($this->reports->getDailyMovements($date));
    }

    public function monthly(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year  = $request->input('year', now()->year);
        return response()->json($this->reports->getMonthlyMovements($month, $year));
    }

    public function yearly(Request $request)
    {
        $year  = $request->input('year', now()->year);
        return response()->json($this->reports->getYearlyMovements($year));
    }

    public function dailyBatchTotal(Request $request)
    {
        $date = $request->query('date'); // optional, e.g. ?date=2025-08-14
        $total = $this->reports->getDailyBatchTotal($date);

        return response()->json([
            'date' => $date ?: now()->toDateString(),
            'total_batches' => $total,
        ]);
    }

    public function dailyAuditTotal(Request $request)
    {
        $date = $request->query('date');
        $total = $this->reports->getDailyAuditTotal($date);

        return response()->json([
            'date' => $date ?: now()->toDateString(),
            'total_audits' => $total,
        ]);
    }
    public function allCurrentStocksIndex()
    {
        return response()->json($this->reports->getAllCurrentStocks());
    }


}
