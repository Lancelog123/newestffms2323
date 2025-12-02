<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockingLog;
use App\Models\Net;
use Illuminate\Support\Facades\DB;

class StockingLogController extends Controller
{
   
    public function store(Request $request)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'pond_id'     => 'required|exists:ponds,id',
            'species'     => 'required|string',
            'quantity'    => 'required|integer|min:1',
            'action_type' => 'required|string',
            'action_date' => 'required|date',
            'hapa_name'   => 'nullable|string',
            'net_id'      => 'nullable|exists:nets,id',
        ]);

        
        $pond = DB::table('ponds')->where('id', $request->pond_id)->first();
        $pondType = strtolower($pond->type);

        $net_id = null;

      
        if ($pondType !== 'grow_out') {

           
            if (!empty($request->hapa_name)) {
                $net = Net::create([
                    'pond_id'    => $request->pond_id,
                    'identifier' => $request->hapa_name,
                    'quantity'   => 0,
                ]);
                $net_id = $net->id;
            }

           
            if ($request->net_id) {
                $net_id = $request->net_id;

                $net = Net::find($net_id);
                if ($net) {
                    $net->quantity += $request->quantity;
                    $net->save();
                }
            }

        } else {
         
            $net_id = null;
        }

    
        $log = StockingLog::create([
            'user_id'     => $request->user_id,
            'pond_id'     => $request->pond_id,
            'net_id'      => $net_id,
            'species'     => $request->species,
            'quantity'    => $request->quantity,
            'action_type' => $request->action_type,
            'action_date' => $request->action_date,
        ]);

       
        $log->load('net');

        return response()->json([
            'message' => 'Stocking log created successfully',
            'log'     => $log
        ], 201);
    }

   
    public function index(Request $request)
    {
        $query = StockingLog::with('net')->where('quantity', '>', 0);

        if ($request->has('pond_id')) {
            $query->where('pond_id', $request->pond_id);
        }

        $logs = $query->orderBy('action_date', 'desc')->get();

        return response()->json(['data' => $logs]);
    }


    public function getByWorker($pond_id, $user_id)
    {
        $logs = StockingLog::with('net')
            ->where('pond_id', $pond_id)
            ->where('user_id', $user_id)
            ->where('quantity', '>', 0)
            ->orderBy('action_date', 'desc')
            ->get();

        return response()->json(['data' => $logs]);
    }

    
    public function destroy($id)
    {
        $log = StockingLog::findOrFail($id);


        if ($log->net_id) {
            $net = Net::find($log->net_id);
            if ($net) {
                $net->quantity -= $log->quantity;
                $net->quantity = max(0, $net->quantity);
                $net->save();
            }
        }

        $log->delete();

        return response()->json(['message' => 'Stocking log deleted']);
    }
}
