<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuccessRate;
use App\Http\Requests\SuccessRateRequest;

class SuccessRateController extends Controller
{
    // Display a listing of success rates
    public function index()
    {
        return response()->json(['data' => SuccessRate::all()]);
    }

    // Store a newly created success rate
    public function store(SuccessRateRequest $request)
    {
        $input = $request->validated();
        $sr = SuccessRate::create($input);
        return response()->json(['message' => 'SuccessRate created', 'data' => $sr], 201);
    }

    // Show a single success rate
    public function show($id)
    {
        $sr = SuccessRate::findOrFail($id);
        return response()->json(['data' => $sr]);
    }

    // Update a success rate
    public function update(SuccessRateRequest $request, $id)
    {
        $sr = SuccessRate::findOrFail($id);
        $sr->update($request->validated());
        return response()->json(['message' => 'SuccessRate updated', 'data' => $sr]);
    }

    // Delete a success rate
    public function destroy($id)
    {
        $sr = SuccessRate::findOrFail($id);
        $sr->delete();
        return response()->json(['message' => 'SuccessRate deleted']);
    }
}
