<?php
namespace App\Http\Controllers;

use App\Models\TransferLog;
use App\Models\Net;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransferLogController extends Controller
{

    public function index()
    {
        $transfers = TransferLog::with(['user', 'fromNet', 'toNet', 'fromPond'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $transfers]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'      => 'required|exists:users,id',
            'from_pond_id' => 'required|exists:ponds,id', 
            'from_net_id'  => 'nullable|exists:nets,id',    
            'to_net_id'    => 'required|exists:nets,id',
            'quantity'     => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $toNet = Net::find($request->to_net_id);
        if (!$toNet) return response()->json(['message' => 'Target net not found'], 400);

        $toNet->quantity += $request->quantity;
        $toNet->save();

        $transfer = TransferLog::create([
            'user_id'      => $request->user_id,
            'from_net_id'  => $request->from_net_id,
            'from_pond_id' => $request->from_pond_id,
            'to_net_id'    => $toNet->id,
            'quantity'     => $request->quantity,
        ]);

        $transfer->load(['user', 'fromNet', 'toNet', 'fromPond']);

        return response()->json([
            'message'  => 'Transfer recorded successfully',
            'transfer' => $transfer
        ], 201);
    }


    public function show($id)
    {
        $transfer = TransferLog::with(['user', 'fromNet', 'toNet', 'fromPond'])->find($id);
        if (!$transfer) return response()->json(['message' => 'Transfer not found'], 404);
        return response()->json($transfer);
    }

    public function destroy($id)
    {
        $transfer = TransferLog::find($id);
        if (!$transfer) return response()->json(['message' => 'Transfer not found'], 404);

        if ($transfer->from_net_id) {
            $fromNet = $transfer->fromNet;
            $fromNet->quantity += $transfer->quantity;
            $fromNet->save();
        }

        $toNet = $transfer->toNet;
        $toNet->quantity -= $transfer->quantity;
        if ($toNet->quantity < 0) $toNet->quantity = 0;
        $toNet->save();

        $transfer->delete();

        return response()->json(['message' => 'Transfer deleted successfully']);
    }
}
