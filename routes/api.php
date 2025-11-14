<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\FeesController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\managerController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SuccessRateController;
use App\Http\Controllers\Admin\SchoolTeacherController;


use App\Http\Controllers\Manager\ManagerAuthController;
use App\Http\Controllers\manager\SchoolTeacherController as ManagerSchoolTeacherController;
use App\Http\Controllers\manager\TeacherController as managerTeacherController;

use App\Http\Controllers\User\CommentsController;
use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\User\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Limucontroller;
//get for index and show
//post for store
//put for update    
//delete for destroy

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');


Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);
Route::post('/managerlogin', [ManagerAuthController::class, 'login']);
Route::post('/adminlogin', [AdminAuthController::class, 'login']);

//this for the authenticated user only
Route::middleware('auth:api')->group(function () {
    Route::get('/user', [UserAuthController::class, 'getUser']);
    Route::put('/user', [UserAuthController::class, 'updateUser']);
    Route::get('/logout', [UserAuthController::class, 'logout']);

    //put the controllers that belong to authenticated users only here
    Route::apiResource('comments', CommentsController::class);
    Route::apiResource('rating', RatingController::class);
});



//this for the authenticated admin only
Route::middleware('auth:admin')->group(function () {
    Route::get('/adminlogout', [AdminAuthController::class, 'logout']);

    //put the controllers that belong to authenticated admin only here
    Route::apiResource('fees', FeesController::class);
    Route::apiResource('grade', GradeController::class);
    route::apiResource('SuccessRate', SuccessRateController::class);
    Route::apiResource('manager', managerController::class);
    Route::apiResource('school', SchoolController::class);
    Route::apiResource('admin/schoolTeacher', SchoolTeacherController::class);
});




//this for the authenticated manger only
Route::middleware('auth:manager')->group(function () {
    Route::get('/manageProfile', [ManagerAuthController::class, 'getUser']);
    Route::put('/updateManager', [ManagerAuthController::class, 'updateUser']);
    Route::get('/managerlogout', [ManagerAuthController::class, 'logout']);

    //put the controllers that belong to authenticated manager only here
    Route::apiResource('teacher', managerTeacherController::class);
    route::apiResource('managerSchoolTeacher', ManagerSchoolTeacherController::class);
});

Route::apiResource('Limu', LimuController::class);





