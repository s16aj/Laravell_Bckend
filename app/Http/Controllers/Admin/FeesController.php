<?php

namespace App\Http\Controllers\Admin;
use App\Models\Fees;
use App\Http\Controllers\Controller;
use App\Http\Requests\FeesRequest;
use Illuminate\Http\Request;

class FeesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$feeses =fees::all();
        $feeses = Fees::with(['grade', 'school'])->get();
        return response()->json(['data' => $feeses]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FeesRequest $request)
    {
        $input = $request->validated();
         Fees::create($input);
         return response()->json(['message' => 'Fees created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $fees = Fees::findOrFail($id);
        return response()->json(['data' => $fees]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FeesRequest $request, string $id)
    {
        $input = $request->validated();
        $fees = Fees::findOrFail($id);
        $fees->update($input);
        return response()->json(['message' => 'Fees updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $fees = Fees::findOrFail($id);
        $fees->delete();
        return response()->json(['message' => 'Fees deleted successfully']);
    }
}
