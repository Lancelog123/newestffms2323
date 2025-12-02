<?php

namespace App\Http\Controllers;

use App\Models\Pond;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PondController extends Controller
{
 
    public function allPonds()
    {
        $ponds = Pond::select('id', 'name', 'type', 'category', 'location')
                     ->orderBy('name')
                     ->get();

        return response()->json(['data' => $ponds]);
    }


    public function index(Request $request)
    {
        $worker_id = $request->query('worker_id');

        if (!$worker_id) {
            return response()->json(['data' => []]); 
        }

        $ponds = Pond::whereHas('workers', fn($q) => $q->where('users.id', $worker_id))
                     ->select('id', 'name', 'type', 'category', 'location')
                     ->orderBy('name')
                     ->get();

        return response()->json(['data' => $ponds]);
    }


    public function show($id)
    {
        $pond = Pond::with('workers:id,fullname')
                    ->select('id', 'name', 'type', 'category', 'location', 'created_at', 'updated_at')
                    ->find($id);

        if (!$pond) {
            return response()->json(['message' => 'Pond not found'], 404);
        }

        return response()->json(['pond' => $pond]);
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:100',
            'type'     => 'required|in:growout,fingerlings,breeders',
            'category' => 'required|in:mud,concrete',
            'location' => 'nullable|string|max:255',
            'workers'  => 'nullable|array',
            'workers.*'=> 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pond = Pond::create($request->only(['name','type','category','location']));

        if ($request->has('workers')) {
            $pond->workers()->sync($request->workers);
        }

        $pond->load('workers:id,fullname');

        return response()->json([
            'message' => 'Pond created successfully',
            'pond'    => $pond
        ], 201);
    }

 
    public function update(Request $request, $id)
    {
        $pond = Pond::find($id);

        if (!$pond) {
            return response()->json(['message' => 'Pond not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:100',
            'type'     => 'required|in:growout,fingerlings,breeders',
            'category' => 'required|in:mud,concrete',
            'location' => 'nullable|string|max:255',
            'workers'  => 'nullable|array',
            'workers.*'=> 'exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pond->update($request->only(['name','type','category','location']));

        if ($request->has('workers')) {
            $pond->workers()->sync($request->workers);
        }

        $pond->load('workers:id,fullname');

        return response()->json([
            'message' => 'Pond updated successfully',
            'pond'    => $pond
        ]);
    }

    public function destroy($id)
    {
        $pond = Pond::find($id);

        if (!$pond) {
            return response()->json(['message' => 'Pond not found'], 404);
        }

        $pond->delete();

        return response()->json(['message' => 'Pond deleted successfully']);
    }
}
