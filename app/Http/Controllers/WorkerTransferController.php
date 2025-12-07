<?php

namespace App\Http\Controllers;

use App\Models\TransferLog;
use App\Models\Net;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WorkerTransferController extends Controller
{
    // List worker's pending transfers
    public function index(Request $request)
    {
        $workerId = $request->user()->id;

        $transfers = TransferLog::with(['fromPond', 'fromNet', 'toNet'])
            ->where('user_id', $workerId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['data' => $transfers]);
    }

    // Create transfer (breeders → nets OR fingerlings → grow-out)
    public function store(Request $request)
    {
        $workerId = $request->user()->id;

        $fromPond = DB::table('ponds')->where('id', $request->from_pond_id)->first();
        $sourceNet = $request->from_net_id ? Net::find($request->from_net_id) : null;
        $toNet = $request->to_net_id ? Net::find($request->to_net_id) : null;
        $toPond = $request->to_pond_id ? DB::table('ponds')->where('id', $request->to_pond_id)->first() : null;

        if (!$fromPond) {
            return response()->json(['message'=>'Invalid source pond'], 422);
        }

        $fromType = strtolower($fromPond->type);

        // Define transfer type
        if ($fromType === 'breeders') {
            $transferType = 'breeder_to_net';
        } elseif ($fromType === 'fingerlings') {
            $transferType = 'fingerlings_to_growout';
        } else {
            return response()->json(['message'=>'Invalid source pond type for transfer'], 422);
        }

        // Validation rules
        $rules = [
            'from_pond_id' => 'required|exists:ponds,id',
            'from_net_id'  => 'required|exists:nets,id',
            'quantity'     => 'required|integer|min:1',
        ];

        if ($transferType === 'breeder_to_net') {
            $rules['to_net_id'] = 'required|exists:nets,id|different:from_net_id';
        } else { // fingerlings_to_growout
            $rules['to_pond_id'] = 'required|exists:ponds,id';
            $rules['to_net_id'] = 'nullable|exists:nets,id|different:from_net_id';
        }

        $validator = Validator::make($request->all(), $rules, [
            'to_net_id.different' => 'Destination net must be different from source net',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        // Check source net quantity
        if ($sourceNet && $sourceNet->quantity < $request->quantity) {
            return response()->json(['message'=>'Insufficient fish in source net'], 400);
        }

        // Create pending transfer
        $transfer = TransferLog::create([
            'user_id'      => $workerId,
            'from_pond_id' => $request->from_pond_id,
            'from_net_id'  => $request->from_net_id,
            'to_net_id'    => $request->to_net_id ?? null,
            'to_pond_id'   => $request->to_pond_id ?? null,
            'quantity'     => $request->quantity,
            'status'       => 'pending',
        ]);

        return response()->json([
            'message'=>'Transfer request created successfully',
            'transfer'=>$transfer
        ], 201);
    }

    // Cancel pending transfer
    public function destroy(Request $request, $id)
    {
        $workerId = $request->user()->id;

        $transfer = TransferLog::where('user_id', $workerId)
            ->where('status', 'pending')
            ->find($id);

        if (!$transfer) {
            return response()->json(['message' => 'Pending transfer not found'], 404);
        }

        $transfer->delete();

        return response()->json(['message' => 'Pending transfer deleted successfully']);
    }
}
