<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuccessRateRequest;
use App\Models\SuccessRate;
use Illuminate\Http\Request;
//SuccessRate
class SuccessRateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$SuccessRates=SuccessRate::all();
        $SuccessRates = SuccessRate::with(['school'])->get();
        return response()->json(['data' => $SuccessRates]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuccessRateRequest $request)
    {
        $input = $request->validated();
        $SuccessRate = SuccessRate::create($input);
        return response()->json(['message' => 'SuccessRate created successfully', 'data' => $SuccessRate], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $SuccessRate = SuccessRate::findOrFail($id);
        return response()->json(['data' => $SuccessRate]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SuccessRateRequest $request, string $id)
    {
        $input = $request->validated();
        $SuccessRate = SuccessRate::findOrFail($id);
        $SuccessRate->update($input);
        return response()->json(['message' => 'SuccessRate updated successfully', 'data' => $SuccessRate]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $SuccessRate = SuccessRate::findOrFail($id);
        $SuccessRate->delete();
        return response()->json(['message' => 'SuccessRate deleted successfully']);
    }
}
