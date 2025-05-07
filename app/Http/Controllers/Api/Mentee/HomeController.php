<?php

namespace App\Http\Controllers\Api\Mentee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;

    public function index (Request $request){

        $query = User::query()->with(
            'mentoreProfile',
            'mentoreProfile.mentorshipSchedules',
            'mentoreProfile.mentorshipSchedules.scheduleTimeSlots'
        );

        if ($request->has("search") && $request->search != null) {
            $query->where("name", "like", "%" . $request->search . "%");
        }
        $query->wherehas("mentoreProfile.mentorshipSchedules");
        
        $data=$query->get();
        
        if($data->isEmpty()){
            return $this->error([],'No mentors found',404);
        }

        return $this->success($data,'Mentors found successfully',200);
    }

    public function mentoreDetails($id){
        $mentor=User::where('id',$id)
                    ->with('mentoreProfile','mentoreProfile.mentorshipSchedules','mentoreProfile.mentorTopics','mentoreProfile.mentorshipSchedules.scheduleTimeSlots')
                    ->first();

        if(!$mentor){
            return $this->error([],'Mentor details not found',404);
        }

        return $this->success($mentor,'mentor details',200);
    }
}
