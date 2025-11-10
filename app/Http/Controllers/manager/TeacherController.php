<?php

namespace App\Http\Controllers\manager;
use App\Models\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Teachers = Teacher::all();
        return response()->json(['data' => $Teachers]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TeacherRequest $request)
    {
        $input = $request->validated();
        $teacher = Teacher::create($input);
        return response()->json(['message' => 'Teacher created successfully', 'data' => $teacher], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Teacher = Teacher::findOrFail($id);
        return response()->json(['data' => $Teacher]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TeacherRequest $request, string $id)
    {
        $input = $request->validated();
        $Teacher = Teacher::findOrFail($id);
        $Teacher->update($input);
        return response()->json(['message'=> 'Teacher updated successfully', 'data' => $Teacher]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $Teacher = Teacher::findOrFail($id);
        $Teacher->delete();
        return response()->json(['message'=> 'Teacher deleted successfully']);
    }
}
