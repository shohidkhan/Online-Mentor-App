<?php

namespace App\Http\Controllers\Api\Mentee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;

    public function index (){
        $mentors = User::where('role', 'mentor')
                        ->whereHas('mentoreProfile',function($query){
                            $query->has('mentorshipSchedules');
                        })
                        ->with('mentoreProfile','mentoreProfile.mentorshipSchedules','mentoreProfile.mentorshipSchedules.scheduleTimeSlots')
                        ->get();

        if($mentors->isEmpty()){
            return $this->error([],'No mentors found',404);
        }

        return $this->success($mentors,'Mentors found successfully',200);
    }

    public function mentoreDetails($id){
        $mentor=User::where('id',$id)
                    ->with('mentoreProfile','mentoreProfile.mentorshipSchedules','mentoreProfile.mentorshipSchedules.scheduleTimeSlots')
                    ->first();
                    
        if(!$mentor){
            return $this->error([],'Mentor details not found',404);
        }

        return $this->success($mentor,'mentor details',200);
    }
}
