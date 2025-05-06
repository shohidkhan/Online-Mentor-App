<?php

namespace App\Http\Controllers\Api\MentorTopic;

use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use App\Models\MentorTopic;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MentorTopicController extends Controller
{
    use ApiResponse;
    //


    public function index(){
        $user_id=auth('api')->user()->id;
        $mentor_profile_id=MentorProfile::where('user_id',$user_id)->first()->id;
        $data=MentorTopic::where('mentor_profile_id',$mentor_profile_id)->get();
        return $this->success($data,"Mentor topic retrieved successfully",200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            "title"=>"required|string",
            "topic"=>"required|string",
        ]);
        if ($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }
        $user_id=auth('api')->user()->id;
        $mentor_profile_id=MentorProfile::where('user_id',$user_id)->first()->id;
        $data=MentorTopic::create([
            'title'=> $request->title,
            'mentor_profile_id'=> $mentor_profile_id,
            'topic'=> $request->topic,
        ]);
        return $this->success($data,"Mentor topic created successfully",201);
    }



}
