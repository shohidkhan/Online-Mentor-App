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
            ->select('id','name','role','avatar','status')
            ->with('mentoreProfile:id,user_id,expertise',)
            ->where('role', 'mentor')
            ->where('status','active')
            ->whereHas("userCategories", function ($query) {
                $loggedUserCategory = UserCategory::where("user_id", auth('api')->user()->id)
                    ->pluck('category_id');
                $query->whereIn("category_id", $loggedUserCategory);
            })
            ->wherehas("mentoreProfile.mentorshipSchedules");
        
        //mentor search
        if ($request->has("search") && $request->search != null) {
            $query->where("name", "like", "%" . $request->search . "%");
        }

        //mentor filter
        // 🔎 Profile-based filters
        $profileFilters = [
            'curriculum_id',
            'class_management_id',
            'parent_communication_id',
            'work_life_balance_id',
            'managing_stress_id',
            'conflict_with_colleagues_id'
        ];
        foreach ($profileFilters as $field) {
            if ($request->filled($field)) {
                $query->whereHas("mentoreProfile", function ($q) use ($request, $field) {
                    $q->where($field, $request->$field);
                });
            }
        }
        $data=$query->get();
        
        if($data->isEmpty()){
            return $this->error([],'No mentors found',404);
        }

        return $this->success($data,'Mentors found successfully',200);
    }

    public function mentoreDetails($id){
        $mentor=User::select('id', 'name', 'email','bio','country')->where('status','active')->where('id',$id)
                    ->with(['mentoreProfile:id,user_id,hourly_fee,language,expertise,grade_teach_id','mentoreProfile.gradeTeach','mentoreProfile.mentorshipSchedules:id,mentor_profile_id','mentoreProfile.mentorshipSchedules.scheduleTimeSlots','mentoreProfile.reviews.mentee'])
                    ->first();

        if(!$mentor){
            return $this->error([],'Mentor details not found',404);
        }

        return $this->success($mentor,'mentor details',200);
    }
}
