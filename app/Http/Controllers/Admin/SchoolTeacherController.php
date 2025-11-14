<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolTeacher;

class SchoolTeacherController extends Controller
{
    /** Display a listing of the resource. */
    public function index()
    {
        $items = SchoolTeacher::all();
        return response()->json(['data' => $items]);
    }

    /** Store a newly created resource in storage. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'schoolID' => ['required','integer'],
            'teacherID' => ['required','integer'],
        ]);

        $item = SchoolTeacher::create($data);
        return response()->json(['message' => 'Created', 'data' => $item], 201);
    }

    /** Display the specified resource. */
    public function show($id)
    {
        $item = SchoolTeacher::findOrFail($id);
        return response()->json(['data' => $item]);
    }

    /** Update the specified resource in storage. */
    public function update(Request $request, $id)
    {
        $item = SchoolTeacher::findOrFail($id);
        $data = $request->validate([
            'schoolID' => ['sometimes','integer'],
            'teacherID' => ['sometimes','integer'],
        ]);
        $item->update($data);
        return response()->json(['message' => 'Updated', 'data' => $item]);
    }

    /** Remove the specified resource from storage. */
    public function destroy($id)
    {
        $item = SchoolTeacher::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
