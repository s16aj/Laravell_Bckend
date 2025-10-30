<?php

namespace App\Http\Controllers\Admin;
use App\Models\Grade;
use App\Http\Controllers\Controller;
use App\Http\Requests\GradeRequest;
use App\Models\School;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::all();
        return response()->json(['data' => $grades]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(GradeRequest $request)
    {
        $input=$request->validated();
        $grade = Grade::create($input);
        return response()->json(['message' => 'Grade created successfully', 'data' => $grade], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $grade = Grade::findOrFail($id);
        return response()->json(['data' => $grade]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GradeRequest $request, string $id)
    {
        $input=$request -> validated();
        $grade = Grade::findOrFail($id);
        $grade->update($input);
        return response()->json(['message' => 'Grade updated successfully', 'data' => $grade]);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $grade=Grade::findorfail($id);
        $grade->delete();
        return response()->json(['message' => 'Grade deleted successfully']);

    }
}
