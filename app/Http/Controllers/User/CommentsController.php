<?php

namespace App\Http\Controllers\User;

use App\Models\Comments;


use App\Http\Controllers\Controller;
use App\Http\Requests\CommentsRequest;
use Illuminate\Http\Request;
//Comment
class CommentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$Comments=Comments::all();
        $Comments = Comments::where('user_id', auth('user')->id())->get();
        return response()->json(['data' => $Comments]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CommentsRequest $request)
    {
        $input = $request->validated();
        $input['userId']=auth('user')->id();
        $Comment = Comments::create($input);
        return response()->json(['message' => 'Comment added successfully', 'data' => $Comment], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Comment = Comments::where('id',$id)->where('userId',auth('user')->id())->firstOrFail();
        return response()->json(['data' => $Comment]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CommentsRequest $request, string $id)
    {
        $input = $request->validated();
        $input['userId']=auth('user')->id();
         $Comment = Comments::where('id',$id)->where('userId',auth('user')->id())->firstOrFail();
        $Comment->update($input);
        return response()->json(['message' => 'Comment updated successfully', 'data' => $Comment]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $Comment = Comments::where('id',$id)->where('userId',auth('user')->id())->firstOrFail();
        $Comment->delete();
        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
