<?php

namespace App\Http\Controllers;

use App\Models\Net;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class NetController extends Controller
{

    public function index(Request $request)
    {
        $pond_id = $request->query('pond_id');

      
        if ($pond_id) {
            $pond = DB::table('ponds')->where('id', $pond_id)->first();

            if (!$pond) {
                return response()->json(['data' => []]);
            }

     
            if (strtolower($pond->type) === 'growout') {
                return response()->json(['data' => []]);
            }
        }


        $query = Net::select('id', 'pond_id', 'identifier', 'quantity')
                    ->when($pond_id, fn($q) => $q->where('pond_id', $pond_id))
                    ->orderBy('identifier');

        $nets = $query->paginate(50);

        return response()->json(['data' => $nets]);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pond_id'    => 'required|exists:ponds,id',
            'identifier' => 'required|string|max:100',
            'quantity'   => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        
        $pond = DB::table('ponds')->where('id', $request->pond_id)->first();
        if ($pond && strtolower($pond->type) === 'growout') {
            return response()->json([
                'errors' => ['pond_id' => ['Grow-out ponds cannot have nets']]
            ], 422);
        }

        $net = Net::create($request->all());

        return response()->json([
            'message' => 'Net created successfully',
            'net' => $net
        ], 201);
    }

    
    public function update(Request $request, $id)
    {
        $net = Net::findOrFail($id);

        $request->validate([
            'identifier' => 'required|string|max:100',
            'quantity'   => 'nullable|integer|min:0',
        ]);

        $net->update([
            'identifier' => $request->identifier,
            'quantity'   => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Net updated successfully',
            'net' => $net
        ]);
    }


    public function destroy($id)
    {
        $net = Net::findOrFail($id);


        $pond = DB::table('ponds')->where('id', $net->pond_id)->first();
        if ($pond && strtolower($pond->type) === 'growout') {
            return response()->json([
                'errors' => ['net' => ['Grow-out ponds have no nets to delete']]
            ], 422);
        }

        $net->delete();

        return response()->json([
            'message' => 'Net deleted successfully'
        ]);
    }
}
