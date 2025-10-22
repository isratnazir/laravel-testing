<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('get-students', [StudentController::class,'getStudents']);
Route::get('create-student', [StudentController::class,'createStudent']);
Route::get('delete-student', [StudentController::class,'deleteStudent']);
Route::get('update-student', [StudentController::class,'updateStudent']);
/////////teacher routs
Route::get('create-teacher', [TeacherController::class,'createTeacher']);
Route::get('update-teacher', [TeacherController::class,'updateTeacher']);
Route::get('delete-teacher', [TeacherController::class,'deleteTeacher']);
Route::get('/', function () {
    return view('welcome');
});


