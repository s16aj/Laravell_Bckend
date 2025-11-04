<?php

use App\Http\Controllers\Admin\FeesController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\managerController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SuccessRateController;


use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\manager\SchoolTeacherController;

use App\Http\Controllers\user\CommentsController;
use App\Http\Controllers\user\RatingController;
use App\Http\Controllers\User\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//get for index and show
//post for store
//put for update    
//delete for destroy
/*route::get('manager', [managerController::class, 'index']);
route::get('manager/{id}', [managerController::class, 'show']);
route::post('manager', [managerController::class, 'store']);//the space is important
route::put('manager/{id}', [managerController::class, 'update']);
route::delete('manager/{id}', [managerController::class, 'destroy']);*/
Route::apiResource('manager', managerController::class);


// this route is to do the 5 functions all at once 
// its the best practive we do it for all controllers
Route::apiResource('school', SchoolController::class);
/*
Route::get('school', [SchoolController::class, 'index']);
Route::get('school/{id}', [SchoolController::class, 'show']);
Route::post('school', [SchoolController::class, 'store']); // the space is important
Route::put('school/{id}', [SchoolController::class, 'update']);
Route::delete('school/{id}', [SchoolController::class, 'destroy']);*/

Route::apiResource('teacher', AdminTeacherController::class);
Route::apiResource('fees', FeesController::class);
Route::apiResource('grade', GradeController::class);
route::apiResource('SuccessRate', SuccessRateController::class);
route::apiResource('SchoolTeacher', SchoolTeacherController::class);



Route::middleware('auth:user')->group(function () {
    Route::get('/user', [UserAuthController::class, 'getUser']);
    Route::put('/user', [UserAuthController::class, 'updateUser']);
    Route::post('/logout', [UserAuthController::class, 'logout']);

    //put the controllers that belong to authenticated users only here
    route::apiResource('Comments', CommentsController::class);
    route::apiResource('Rating', RatingController::class);
});
Route::get('/', function () {
    return response()->json(['message' => 'Hello world!']);
});

Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);