<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use LaravelGoReports\JSONReport;

class JsonReportController extends Controller
{
    /**
     * Example 1: Basic Data Dump
     * --------------------------
     * Streams every column from the 'reports' table.
     * 
     * Route: GET /reports/basic
     */
    public function basicReport()
    {
        $query = DB::table('reports')
            ->select('id', 'name', 'email', 'amount', 'status', 'created_at');

        return JSONReport::fromEloquent($query);
    }

    /**
     * Example 2: Financial Filtered Report
     * ------------------------------------
     * Demonstrates dynamic filtering using Decimal 'amount' and String 'status'.
     * Perfect for testing input-driven reports.
     * 
     * Route: GET /reports/filtered?status=completed&min_amount=100
     */
    public function filteredReport(Request $request)
    {
        $query = DB::table('reports')
            ->select('id', 'name', 'amount', 'status', 'created_at')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->min_amount, fn($q) => $q->where('amount', '>=', $request->min_amount))
            ->orderBy('created_at', 'desc');

        return JSONReport::fromEloquent($query);
    }

    /**
     * Example 3: Searchable Report
     * ----------------------------
     * Demonstrates using the 'LIKE' operator for full-text search.
     * The Eloquent Tunnel handles the operator mapping to the Go engine.
     * 
     * Route: GET /reports/search?term=john
     */
    public function searchReport(Request $request)
    {
        $query = DB::table('reports')
            ->select('id', 'name', 'email', 'status')
            ->when($request->term, fn($q) => $q->where('name', 'LIKE', "%{$request->term}%"))
            ->limit(100);

        return JSONReport::fromEloquent($query);
    }

    /**
     * Note on JOINs:
     * --------------
     * To perform a JOIN, simply use the standard ->join() syntax.
     * Ensure your 'reports' table has the necessary foreign keys (e.g., user_id).
     */
}
