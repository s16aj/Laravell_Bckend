<?php

namespace App\Http\Controllers\manager;

use App\Models\SchoolTeacher;
use Illuminate\Support\Facades\Log;


use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolTeacherRequest;
use App\Http\Resources\schoolResource;
use App\Http\Resources\SchoolTeacherResource;
use App\Models\Manager;
use Illuminate\Http\Request;
//SchoolTeacher
class SchoolTeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$SchoolTeachers=SchoolTeacher::all();
        $manger=Manager::where('id',auth('manager')->id())->first();
        $School=auth('manager')->user()->schoolID;
        $SchoolTeachers = SchoolTeacher::where('schoolID',$School)->with(['school', 'teacher','grade'])->get();
        //return response()->json(['data' => $SchoolTeachers]);
        return SchoolTeacherResource::collection($SchoolTeachers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SchoolTeacherRequest $request)
    {
        
        $input = $request->validated();
        $manger=Manager::where('id',auth('manager')->id())->firstOrFail();
        $input['schoolID']=$manger->schoolID;
        SchoolTeacher::create($input);
        return response()->json(['message' => 'SchoolTeacher created successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // load relations so the resource can access school/teacher/grade names
        $SchoolTeacher = SchoolTeacher::with(['school', 'teacher', 'grade'])->findOrFail($id);
        return new SchoolTeacherResource($SchoolTeacher);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SchoolTeacherRequest $request, string $id)
    {
        $input = $request->validated();
        $SchoolTeacher = SchoolTeacher::findOrFail($id);
        $SchoolTeacher->update($input);
        return response()->json(['message' => 'SchoolTeacher updated successfully', 'data' => $SchoolTeacher]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $SchoolTeacher = SchoolTeacher::findOrFail($id);
        $SchoolTeacher->delete();
        return response()->json(['message' => 'SchoolTeacher deleted successfully']);
    }
}
