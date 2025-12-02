<?php

namespace App\Http\Controllers;

use App\Models\HarvestLog;
use App\Models\Pond;
use App\Models\Net;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HarvestLogController extends Controller
{

    public function index(Request $request)
    {
        $query = HarvestLog::select(
                'id','pond_id','net_id','type','species',
                'size_inch','fish_qty','price_per_unit','total_amount','buyer_name','created_at'
            )
            ->with([
                'pond:id,name',
                'net:id,name'
            ]);

        if ($request->pond_id) {
            $query->where('pond_id', $request->pond_id);
        }

        $harvests = $query->orderBy('created_at', 'desc')->paginate(50);

        return response()->json(['data' => $harvests]);
    }

 
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pond_id'        => 'required|exists:ponds,id',
            'net_id'         => 'nullable|exists:nets,id',
            'type'           => 'required|in:grow_out,fingerlings,breeders',
            'species'        => 'required|string|max:100',
            'size_inch'      => 'required|numeric|min:0.1',
            'fish_qty'       => 'required|integer|min:1',
            'price_per_unit' => 'required|numeric|min:0',
            'buyer_name'     => 'nullable|string|max:255'
        ]);
    
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        $harvestQty = $request->fish_qty;
        $total = $harvestQty * $request->price_per_unit;
    
        $pond = Pond::find($request->pond_id);
        if (!$pond) {
            return response()->json(['message' => 'Pond not found'], 404);
        }
    
        if ($request->type === 'grow_out') {
            Net::where('pond_id', $pond->id)->update(['quantity' => 0]);
        } elseif ($request->type === 'fingerlings') {
            if (!$request->net_id) {
                return response()->json(['message'=>'net_id is required for fingerlings harvest'], 422);
            }
    
            $net = Net::find($request->net_id);
            if (!$net) {
                return response()->json(['message'=>'Net not found'], 404);
            }
    
            $deduct = min($net->quantity, $harvestQty);
            $net->quantity -= $deduct;
            $net->save();
        }
        $harvest = HarvestLog::create([
            'user_id'        => $request->user()->id, 
            'pond_id'        => $request->pond_id,
            'net_id'         => $request->net_id ?? null,
            'type'           => $request->type,
            'species'        => $request->species,
            'size_inch'      => $request->size_inch,
            'fish_qty'       => $request->fish_qty,
            'price_per_unit' => $request->price_per_unit,
            'total_amount'   => $total,
            'buyer_name'     => $request->buyer_name,
        ]);
        
    
        return response()->json([
            'message' => 'Harvest log recorded successfully',
            'harvest' => $harvest
        ], 201);
    }

 
    public function show($id)
    {
        $harvest = HarvestLog::select(
                'id','pond_id','net_id','type','species',
                'size_inch','fish_qty','price_per_unit','total_amount','buyer_name','created_at'
            )
            ->with(['pond:id,name','net:id,name'])
            ->find($id);

        if (!$harvest) {
            return response()->json(['message' => 'Harvest not found'], 404);
        }

        return response()->json($harvest);
    }


    public function destroy($id)
    {
        $harvest = HarvestLog::find($id);
        if (!$harvest) {
            return response()->json(['message' => 'Harvest not found'], 404);
        }

        $harvest->delete();

        return response()->json(['message' => 'Harvest log deleted successfully']);
    }
}
