<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getTotalStocks()
    {
        return DB::table('batches as b')
        ->join('stocks as s', 's.id', 'b.stocks_id')
        ->select(DB::raw('SUM(b.quantity) as total_stock'))
        ->first();
    }
    public function getCurrentTotalStocks()
    {
        $auditsPerBatch = DB::table('audits')
            ->select('batch_id', DB::raw('SUM(quantity) as audits_sum'))
            ->groupBy('batch_id');

        return DB::table('batches as b')
            ->leftJoinSub($auditsPerBatch, 'a_sum', function ($join) {
                $join->on('a_sum.batch_id', 'b.id');
            })
            ->select(
                DB::raw('SUM(b.quantity - COALESCE(a_sum.audits_sum, 0)) as current_total_stock')
            )
            ->first();
    }
    public function getCurrentStockById($stockId)
    {
        $auditsPerBatch = DB::table('audits')
            ->select('batch_id', DB::raw('SUM(quantity) as audits_sum'))
            ->groupBy('batch_id');

        return DB::table('batches as b')
            ->leftJoinSub($auditsPerBatch, 'a_sum', function ($join) {
                $join->on('a_sum.batch_id', 'b.id');
            })
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                's.id as stock_id',
                's.name',
                DB::raw('SUM(b.quantity - COALESCE(a_sum.audits_sum,0)) as current_stock')
            )
            ->where('s.id', $stockId) // filter by stock ID
            ->groupBy('s.id', 's.name')
            ->first(); // single record
    }
    public function getAllCurrentStocks()
    {
        $auditsPerBatch = DB::table('audits')
            ->select('batch_id', DB::raw('SUM(quantity) as audits_sum'))
            ->groupBy('batch_id');

        return DB::table('batches as b')
            ->leftJoinSub($auditsPerBatch, 'a_sum', function ($join) {
                $join->on('a_sum.batch_id', 'b.id');
            })
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                's.id as stock_id',
                's.name',
                DB::raw('SUM(b.quantity - COALESCE(a_sum.audits_sum,0)) as current_stock')
            )
            ->groupBy('s.id', 's.name')
            ->get();
    }


    public function getDailyMovements($date)
    {
        $batchesQuery = DB::table('batches as b')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('DATE(b.created_at) as date'),
                's.id as stock_id',
                's.name',
                'b.status', // include status
                DB::raw('SUM(b.quantity) as total_movement'),
                DB::raw("'batch' as source")
            )
            ->whereDate('b.created_at', $date)
            ->groupBy('date', 's.id', 's.name', 'b.status');

        $auditsQuery = DB::table('audits as a')
            ->join('batches as b', 'b.id', 'a.batch_id')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('DATE(a.created_at) as date'),
                's.id as stock_id',
                's.name',
                'a.status', // include status
                DB::raw('SUM(a.quantity) as total_movement'),
                DB::raw("'audit' as source")
            )
            ->whereDate('a.created_at', $date)
            ->groupBy('date', 's.id', 's.name', 'a.status');

        return $auditsQuery
            ->unionAll($batchesQuery)
            ->orderBy('date')
            ->get();

    }

    public function getMonthlyMovements($month, $year)
    {
            // Monthly totals from batches
        $batchesQuery = DB::table('batches as b')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('MONTH(b.created_at) as month'),
                's.id as stock_id',
                's.name',
                'b.status', // include status
                DB::raw('SUM(b.quantity) as total_movement'),
                DB::raw("'batch' as source")
            )
            ->whereMonth('b.created_at', $month)
            ->groupBy('month', 's.id', 's.name', 'b.status');

        // Monthly totals from audits
        $auditsQuery = DB::table('audits as a')
            ->join('batches as b', 'b.id', 'a.batch_id')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('MONTH(a.created_at) as month'),
                's.id as stock_id',
                's.name',
                'a.status', // include status
                DB::raw('SUM(a.quantity) as total_movement'),
                DB::raw("'audit' as source")
            )
            ->whereMonth('a.created_at', $month)
            ->groupBy('month', 's.id', 's.name', 'a.status');

        // Merge and order by month only
        return $auditsQuery
            ->unionAll($batchesQuery)
            ->orderBy('month', 'asc')
            ->get();

    }

    public function getYearlyMovements($year)
    {
        $batchesQuery = DB::table('batches as b')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('YEAR(b.created_at) as year'),
                's.id as stock_id',
                's.name',
                'b.status',
                DB::raw('SUM(b.quantity) as total_movement'),
                DB::raw("'batch' as source")
            )
            ->whereYear('b.created_at', $year)
            ->groupBy('year', 's.id', 's.name', 'b.status');

        $auditsQuery = DB::table('audits as a')
            ->join('batches as b', 'b.id', 'a.batch_id')
            ->join('stocks as s', 's.id', 'b.stocks_id')
            ->select(
                DB::raw('YEAR(a.created_at) as year'),
                's.id as stock_id',
                's.name',
                'a.status',
                DB::raw('SUM(a.quantity) as total_movement'),
                DB::raw("'audit' as source")
            )
            ->whereYear('a.created_at', $year)
            ->groupBy('year', 's.id', 's.name', 'a.status');

        return $auditsQuery
            ->unionAll($batchesQuery)
            ->orderBy('year', 'asc')
            ->get();
    }

   
    public function getDailyBatchTotal(?string $date = null): int
    {
        $date = $date ?: now()->toDateString();

        return (int) DB::table('batches')
            ->whereDate('created_at', $date)
            ->sum('quantity');
    }

    public function getDailyAuditTotal(?string $date = null): int
    {
        $date = $date ?: now()->toDateString();

        return (int) DB::table('audits')
            ->whereDate('created_at', $date)
            ->sum('quantity');
    }

}
