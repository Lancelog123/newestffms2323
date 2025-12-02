<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ActivityLogExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\HarvestLog;

class ActivityLogController extends Controller
{
    /**
     * Return activity logs as JSON (for frontend display)
     */
    public function index(Request $request)
    {
        $query = HarvestLog::query()
            ->with([
                'pond:id,name',       // Pond relation
                'net:id,identifier',  // Net relation
                'user:id,fullname'    // User relation (worker)
            ]);

        // Filter by type
        if ($request->query('filter') && $request->query('filter') !== 'all') {
            $query->where('type', $request->query('filter'));
        }

        // Filter by month/year
        if ($request->query('month')) {
            $query->whereMonth('created_at', $request->query('month'));
        }
        if ($request->query('year')) {
            $query->whereYear('created_at', $request->query('year'));
        }

        // Filter by worker
        if ($request->query('worker')) {
            $query->where('user_id', $request->query('worker'));
        }

        $logs = $query->get()->map(function($log) {
            return [
                'type' => $log->type,
                'date' => $log->created_at,
                'pond' => $log->pond->name ?? 'N/A',
                'net'  => $log->net->identifier ?? 'N/A',
                'species' => $log->species,
                'quantity' => $log->fish_qty,
                'worker' => $log->user->fullname ?? 'N/A' // ✅ Use 'user', not 'worker'
            ];
        });

        return response()->json($logs, 200, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Export activity logs to Excel
     */
    public function export(Request $request)
    {
        $filters = [
            'filter' => $request->query('filter', 'all'),
            'month'  => $request->query('month', null),
            'year'   => $request->query('year', null),
            'worker' => $request->query('worker', null),
        ];

        $export = new ActivityLogExport($filters);
        $fileName = 'activity_logs.xlsx';

        return Excel::download($export, $fileName);
    }
}
