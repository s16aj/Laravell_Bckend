<?php

namespace App\Http\Controllers\Admin;
use App\Models\Manager;

use App\Http\Controllers\Controller;
use App\Http\Resources\managerResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class managerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $managers = Manager::with('school')->get();
        //$managers = Manager::get()->load('school); we can use the with or load
        return managerResource::collection($managers);
        //return response()->json(['data' => $managers]);
        // we use the resource to customize the output

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => ['required'],
            'userName' => ['required','unique:managers,userName'],
            'phonenumber' => ['required','unique:managers,phonenumber'],
            'password' => ['required','string'],
            'schoolID' => ['required','exists:schools,id','unique:managers,schoolID'],
        ]);
         Manager::create($input);
         return response()->json(['message' => 'manager created successfully']);
    }
    /**    {
     
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $manager = Manager::findOrFail($id);
        return new managerResource($manager);
        //here we dont need to use collection because its a single item
        // return response()->json(['data' => $manager]);
        // we use the resource to customize the output
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $input = $request->validate([
            'name' => ['required'],
            'userName' => ['required','unique:managers,userName,'.$id],
            'phonenumber' => ['required'],
            'password' => ['required','string'],
            'schoolID' => ['required','exists:schools,id'],
        ]);

        $manager=Manager::findOrFail($id);
        $manager->update($input);

         return response()->json(['message' => 'manager updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $manager = Manager::findOrFail($id);
        $manager->delete();
        return response()->json(['message'=> 'manager deleted successfully']);
    }
}
