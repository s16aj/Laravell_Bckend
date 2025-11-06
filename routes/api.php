<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\FeesController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\managerController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SuccessRateController;


use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Manager\ManagerAuthController;
use App\Http\Controllers\manager\SchoolTeacherController;

use App\Http\Controllers\user\CommentsController;
use App\Http\Controllers\user\RatingController;
use App\Http\Controllers\User\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//get for index and show
//post for store
//put for update    
//delete for destroy


//this for the authenticated users only
Route::get('/', function () {
    return response()->json(['message' => 'Hello world!']);
});

Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);

Route::middleware('auth:user')->group(function () {
    Route::get('/user', [UserAuthController::class, 'getUser']);
    Route::put('/user', [UserAuthController::class, 'updateUser']);
    Route::post('/logout', [UserAuthController::class, 'logout']);

    //put the controllers that belong to authenticated users only here
    route::apiResource('Comments', CommentsController::class);
    route::apiResource('Rating', RatingController::class);
});



//this for the authenticated admin only
Route::get('/', function () {
    return response()->json(['message' => 'Hello world!']);
});

Route::post('/register', [AdminAuthController::class, 'register']);
Route::post('/login', [AdminAuthController::class, 'login']);

Route::middleware('auth:admin')->group(function () {
    Route::get('/user', [AdminAuthController::class, 'getUser']);
    Route::put('/user', [AdminAuthController::class, 'updateUser']);
    Route::post('/logout', [AdminAuthController::class, 'logout']);

    //put the controllers that belong to authenticated admin only here
    Route::apiResource('fees', FeesController::class);
    Route::apiResource('grade', GradeController::class);
    route::apiResource('SuccessRate', SuccessRateController::class);
    Route::apiResource('manager', managerController::class);
    Route::apiResource('school', SchoolController::class);
});




//this for the authenticated manger only
Route::get('/', function () {
    return response()->json(['message' => 'Hello world!']);
});

Route::post('/register', [ManagerAuthController::class, 'register']);
Route::post('/login', [ManagerAuthController::class, 'login']);
Route::middleware('auth:admin')->group(function () {
    Route::get('/user', [ManagerAuthController::class, 'getUser']);
    Route::put('/user', [ManagerAuthController::class, 'updateUser']);
    Route::post('/logout', [ManagerAuthController::class, 'logout']);

    //put the controllers that belong to authenticated manager only here
    Route::apiResource('teacher', AdminTeacherController::class);
    route::apiResource('SchoolTeacher', SchoolTeacherController::class);
});





