<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\RatingRequest;
use Illuminate\Http\Request;
//Rating
use App\Models\Rating;
class RatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$Ratings=Rating::all();
        $Rates = Rating::where('userID', auth('api')->id())->get();
        return response()->json(['data' => $Rates]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RatingRequest $request)
    {
        $input = $request->validated();
        $input['userID']=auth('api')->id();
        // ensure rating has a non-null value so DB default is not bypassed
        if (!isset($input['rating']) || $input['rating'] === null) {
            $input['rating'] = 1; // default rating
        }
        $Rate = Rating::create($input);
        return response()->json(['message' => 'Rate added successfully', 'data' => $Rate], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $Rate = Rating::where('id',$id)->where('userID',auth('api')->id())->firstOrFail();
        return response()->json(['data' => $Rate]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RatingRequest $request, string $id)
    {
        $input = $request->validated();
        $input['userID']=auth('api')->id();
         $Rate = Rating::where('id',$id)->where('userID',auth('api')->id())->firstOrFail();
        $Rate->update($input);
        return response()->json(['message' => 'Rate updated successfully', 'data' => $Rate]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $Rate = Rating::where('id',$id)->where('userID',auth('api')->id())->firstOrFail();
        $Rate->delete();
        return response()->json(['message' => 'Rate deleted successfully']);
    }
}
