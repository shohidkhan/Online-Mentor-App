<?php

use App\Http\Controllers\Api\FAQ\FAQController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Curriculum\CurriculumController;
use App\Http\Controllers\Api\GradeTeach\GradeTeachController;
use App\Http\Controllers\Api\ManageStress\ManageStressController;
use App\Http\Controllers\Api\ClassManagement\ClassManagementController;
use App\Http\Controllers\Api\WorkLifeBalance\WorkLifeBalanceController;
use App\Http\Controllers\Api\ParentCommunication\ParentCommunicationController;
use App\Http\Controllers\Api\ConflictWithColleague\ConflictWithColleagueController;
use App\Http\Controllers\Api\MentorshipSchedule\MentorshipScheduleController;
use App\Http\Controllers\Api\MentorTopic\MentorTopicController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('/user/register', [RegisterController::class, 'userRegister'])->name('user.register');
Route::post('/user/login', [LoginController::class,'login'])->name('user.login');
Route::post('/otp/verify', [RegisterController::class,'otpVarify'])->name('user.verify');
Route::post('/user/otp/resend', [RegisterController::class,'otpResend'])->name('user.otp.resend');

//otp send route for reset password
Route::post("/verify/otp/send", [LoginController::class,'emailVarify'])->name('user.otp.send');
Route::post('/otp/verify/reset', [LoginController::class,'otpVarify'])->name('user.otp.verify');
Route::post('/otp/resend', [LoginController::class,'otpResend'])->name('user.otp.resend.password');

Route::middleware('auth:api')->group(function () {
   
    Route::put('/user/profile/update',[UserController::class,'userUpdate'])->name('user.update');
    Route::get('/user/data',[UserController::class,'userData'])->name('user.data');
    Route::post('/user/logout', [UserController::class,'logout'])->name('user.logout');
    Route::post('password/reset', [LoginController::class,'resetPassword'])->name('user.password.reset');
    // mentorship schedule post routes
    Route::post('/store_mentorship_schedule', [MentorshipScheduleController::class, 'store'])->name('mentorship_schedule.store');
    Route::get("/show_mentorship_schedule/{date}", [MentorshipScheduleController::class, 'show'])->name('mentorship_schedule.show');
    Route::put("/edit_schedule_time/{id}",[MentorshipScheduleController::class,"update"])->name("edit_schedule_time.update");
    Route::delete("/delete_schedule_time/{id}",[MentorshipScheduleController::class,"destroy"])->name("delete_schedule_time.destroy");


    //mentor topic routes
    Route::get("/mentor_topic", [MentorTopicController::class, 'index'])->name('mentor_topic.index');
    Route::post("/mentor_topic_store", [MentorTopicController::class, 'store'])->name('mentor_topic.store');
});


//get curriculum data
Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');

//Get class management data
Route::get('/class_management', [ClassManagementController::class, 'index'])->name('class_management.index');

//Get parent communication data
Route::get('/parent_communication', [ParentCommunicationController::class, 'index'])->name('parent_communication.index');

//Get work life balance data

Route::get('/work_life_balance', [WorkLifeBalanceController::class, 'index'])->name('work_life_balance.index');


//Get manage stress data
Route::get('/manage_stress', [ManageStressController::class, 'index'])->name('manage_stress.index');


//get conflict with colleague data
Route::get('/conflict_with_colleague', [ConflictWithColleagueController::class, 'index'])->name('conflict_with_colleague.index');

//get grade teach data
Route::get('/grade_teach', [GradeTeachController::class, 'index'])->name('grade_teach.index');

//get api data

Route::get("/faq", [FAQController::class, 'index'])->name('faq.index');



