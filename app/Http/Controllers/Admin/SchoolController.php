<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\schoolRequest;
use App\Models\School;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\schoolResource;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schools=School::all();
        //return response()->json(['data' => $schools]);
        return schoolResource::collection($schools);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(schoolRequest $request)
    {
             $input = $request->validated();
                $school = School::create($input);
                return response()->json(['message' => 'School created successfully', 'data' => $school], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $school = School::findOrFail($id);
        //return response()->json(['data' => $school]);
        return new schoolResource($school);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(schoolRequest $request, string $id)
    {
        $input = $request->validated();
        $school = School::findOrFail($id);
        $school->update($input);
        return response()->json(['message' => 'school updated successfully', 'data' => $school]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $school = School::findOrFail($id);
        $school->delete();
        return response()->json(['message' => 'School deleted successfully']);
    }
}
