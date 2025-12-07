<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HarvestLog;
use App\Models\StockingLog;
use App\Models\TransferLog;
use App\Models\BreederStockingLog;

class ActivityLogController extends Controller
{
    /**
     * Get all approved logs
     */
    public function approvedLogs(Request $request)
    {
        try {
            $userId = $request->user()->id;
            $role   = $request->user()->role;

            // ------------------------------
            // 1️⃣ Harvest Logs (approved)
            // ------------------------------
            $harvests = HarvestLog::with(['pond:id,name', 'net:id,identifier', 'user:id,fullname'])
                ->where('status', 'approved')
                ->when($role !== 'admin', fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(fn($h) => [
                    'id' => $h->id,
                    'action' => 'harvest',
                    'pond' => $h->pond,
                    'net' => $h->net,
                    'species' => $h->species,
                    'fish_qty' => $h->fish_qty,
                    'size_inch' => $h->size_inch,
                    'price_per_unit' => $h->price_per_unit,
                    'total_amount' => $h->total_amount,
                    'buyer_name' => $h->buyer_name,
                    'user' => $h->user,
                    'created_at' => $h->created_at,
                ]);

            // ------------------------------
            // 2️⃣ Stocking Logs (all)
            // ------------------------------
            $stockings = StockingLog::with(['pond:id,name', 'net:id,identifier', 'user:id,fullname'])
                ->when($role !== 'admin', fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(fn($s) => [
                    'id' => $s->id,
                    'action' => 'stocking',
                    'pond' => $s->pond,
                    'net' => $s->net,
                    'species' => $s->species,
                    'quantity' => $s->quantity,
                    'user' => $s->user,
                    'action_type' => $s->action_type,
                    'action_date' => $s->action_date,
                    'created_at' => $s->created_at,
                ]);

            // ------------------------------
            // 3️⃣ Transfer Logs (approved only)
            // ------------------------------
            $transfers = TransferLog::with(['fromNet:id,identifier', 'toNet:id,identifier', 'user:id,fullname', 'fromPond:id,name'])
                ->where('status', 'approved')
                ->when($role !== 'admin', fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(fn($t) => [
                    'id' => $t->id,
                    'action' => 'transfer',
                    'from_pond' => $t->fromPond,
                    'from_net' => $t->fromNet,
                    'to_net' => $t->toNet,
                    'quantity' => $t->quantity,
                    'user' => $t->user,
                    'created_at' => $t->created_at,
                ]);

            // ------------------------------
            // 4️⃣ Breeder Stocking Logs
            // ------------------------------
            $breeders = BreederStockingLog::with(['pond:id,name', 'user:id,fullname'])
                ->when($role !== 'admin', fn($q) => $q->where('user_id', $userId))
                ->get()
                ->map(fn($b) => [
                    'id' => $b->id,
                    'action' => 'breeder_stocking',
                    'pond' => $b->pond,
                    'species' => $b->species,
                    'male_quantity' => $b->male_quantity,
                    'female_quantity' => $b->female_quantity,
                    'user' => $b->user,
                    'created_at' => $b->created_at,
                ]);

            // ------------------------------
            // Merge all logs & sort by date
            // ------------------------------
            $logs = $harvests->merge($stockings)->merge($transfers)->merge($breeders)
                             ->sortByDesc('created_at')
                             ->values();

            return response()->json([
                'data' => $logs
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to fetch approved logs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
