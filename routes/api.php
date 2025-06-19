<?php

use App\Http\Controllers\Api\ApplyFilter\ApplyFilterController;
use App\Http\Controllers\Api\FAQ\FAQController;
use App\Http\Controllers\Api\Mentee\Booking\BookingController ;
use App\Http\Controllers\Api\Mentor\Booking\BookingController as MentorBookingController;
use App\Http\Controllers\Api\Mentor\MentorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Category\CategoryController;
use App\Http\Controllers\Api\Curriculum\CurriculumController;
use App\Http\Controllers\Api\GradeTeach\GradeTeachController;
use App\Http\Controllers\Api\ManageStress\ManageStressController;
use App\Http\Controllers\Api\ClassManagement\ClassManagementController;
use App\Http\Controllers\Api\WorkLifeBalance\WorkLifeBalanceController;
use App\Http\Controllers\Api\ParentCommunication\ParentCommunicationController;
use App\Http\Controllers\Api\ConflictWithColleague\ConflictWithColleagueController;
use App\Http\Controllers\Api\Mentee\HomeController;
use App\Http\Controllers\Api\Mentee\MenteeController;
use App\Http\Controllers\Api\Mentee\Review\ReviewController;
use App\Http\Controllers\Api\Mentor\HomeController as MentorHomeController;
use App\Http\Controllers\Api\MentorshipSchedule\MentorshipScheduleController;
use App\Http\Controllers\Api\MentorTopic\MentorTopicController;
use App\Http\Controllers\Api\UserCategory\UserCategoryController;
use App\Http\Controllers\Api\Mentor\Review\ReviewController as MentorReviewController;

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


//Register Routes
Route::controller(RegisterController::class)->group(function(){
    Route::post('/user/register', 'userRegister')->name('user.register');
    Route::post('/otp/verify', 'otpVarify')->name('user.verify');
    Route::post('/user/otp/resend', 'otpResend')->name('user.otp.resend');

});


//otp send route for reset password
Route::controller(LoginController::class)->group(function(){
    Route::post('/user/login', 'login')->name('user.login');
    Route::post("/verify/otp/send", 'emailVarify')->name('user.otp.send');
    Route::post('/otp/verify/reset', 'otpVarify')->name('user.otp.verify');
    Route::post('/otp/resend', 'otpResend')->name('user.otp.resend.password');
    Route::post('password/reset',  'resetPassword');
});



Route::middleware('auth:api')->group(function () {
    Route::controller(UserController::class)->group(function(){
        Route::post('/user/profile/update',[UserController::class,'userUpdate'])->name('user.update');
        Route::get('/user/data','userData')->name('user.data');
        Route::post('/user/logout', 'logout')->name('user.logout');

        Route::post("/user/update_password", [UserController::class,'updatePassword'])->name('user_update.password');
         // user profile pic update

        Route::post('/user/avatar/update','userAvatarUpdate');
    });

    // mentorship schedule post routes
    Route::controller(MentorshipScheduleController::class)->group(function(){
        Route::post('/store_mentorship_schedule',  'store')->name('mentorship_schedule.store');
        Route::get("/show_mentorship_schedule/{id}",  'show')->name('mentorship_schedule.show');
        Route::post("/edit_schedule_time/{id}","update")->name("edit_schedule_time.update");
        Route::delete("/delete_schedule_time/{id}","destroy")->name("delete_schedule_time.destroy");
    });

    //mentor topic routes
    Route::controller(MentorTopicController::class)->group(function(){
        Route::get("/mentor_topic",  'index')->name('mentor_topic.index');
        Route::post("/mentor_topic_store",  'store')->name('mentor_topic.store');
    });

    Route::middleware(['mentee'])->group(function(){
        //mentee home api
        Route::controller(HomeController::class)->group(function(){
            Route::get('/home/mentors','index')->name('home_mentors.index');
            Route::get('/home/mentors/details/{id}','mentoreDetails')->name('home_mentors_details.show');
        });

        // review api
        Route::controller(ReviewController::class)->group(function(){
            Route::post("/review_store","store")->name("review.store");
            Route::get("/reviews",'index')->name('review.index');
        });

        Route::controller( BookingController::class)->group(function(){
            Route::post('/booking', 'store')->name('booking.store');
            Route::get("/mentee_booking_lists","menteeBookingLists")->name("mentee_booking_lists");
            Route::get("/mentee_booking_details/{id}","menteBookingDetails")->name("mentee_booking_details");
        });

        Route::controller(MenteeController::class)->group(function(){
            Route::post("/create/mentee/profile","store");
            Route::post('/mentee/professional_info/update','professionalUpdate');
            Route::get('/get/mentee/data','index');
        });
    });


    Route::middleware(['mentor'])->group(function(){
        Route::controller(MentorHomeController::class)->group(function(){
            Route::get("/home_available_meetings","index")->name('home_available_meetings.index');
            Route::get("/meeting_details/{id}","meetingDetails")->name("meeting_details");
        });

        Route::controller(MentorBookingController::class)->group(function(){
            Route::get("/mentor_booking_lists","mentorBookingLists")->name("mentor_booking_lists");
            Route::put("/accept_booking_request/{id}","acceptBookingRequest")->name("accept_booking_request");
        });

        Route::controller(MentorController::class)->group(function(){
            Route::post("/create/mentor/profile","store");
            Route::post('/mentor/professional_info/update','professionalUpdate');
            Route::get('/get/mentor/data','index');
            Route::get('/get/apply','getApply');
            Route::post('/mentor/apply_filter/update','applyFilterUpdate');
        });

        Route::get('/mentor_reviews',[MentorReviewController::class,'index']);
    });


    //mentee and mentor can store category through this api
    Route::post('/store_user_category', [UserCategoryController::class, 'store']);
    Route::get('/get_user_category', [UserCategoryController::class, 'getUserCategory']);
    Route::post('/update_user_category', [UserCategoryController::class, 'updateUserCategory']);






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

//category api data

Route::get('/categories',[CategoryController::class,'index'])->name('category.index');

Route::get('/get_apply_filter',[ApplyFilterController::class,'index']);



