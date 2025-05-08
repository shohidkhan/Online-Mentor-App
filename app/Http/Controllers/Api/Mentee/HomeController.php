<?php

namespace App\Http\Controllers\Api\Mentee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserCategory;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    use ApiResponse;

    public function index (Request $request){


        // dd($loggedUserCategory);
        $query = User::query()
            ->with('mentoreProfile', 'userCategories','mentoreProfile.mentorshipSchedules')
            ->where('role', 'mentor')
            ->whereHas("userCategories", function ($query) {
                $loggedUserCategory = UserCategory::where("user_id", auth('api')->user()->id)
                    ->pluck('category_id');
                $query->whereIn("category_id", $loggedUserCategory);
            })
            ->wherehas("mentoreProfile.mentorshipSchedules");
        if ($request->has("search") && $request->search != null) {
            $query->where("name", "like", "%" . $request->search . "%");
        }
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
