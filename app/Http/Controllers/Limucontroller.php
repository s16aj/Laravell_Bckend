<?php

namespace App\Http\Controllers;

use App\Http\Requests\LimuRequest;
use App\Models\Limu;
use Illuminate\Http\Request;

class Limucontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Limu = Limu::all();
        return response()->json(['data' => $Limu]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LimuRequest $request)
    {
        $input = $request->validated();
        $Limu = Limu::create($input);
        return response()->json(['message' => ' created successfully', 'data' => $Limu], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
