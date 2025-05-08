<?php

namespace App\Http\Controllers\Api\UserCategory;

use App\Http\Controllers\Controller;
use App\Models\UserCategory;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserCategoryController extends Controller
{
    use ApiResponse;


    public function store(Request $request){
        $validator= Validator::make($request->all(),[
            'category_id'=>'required|array',
            'category_id.*'=>'integer',
        ]);

        if($validator->fails()){
            return $this->error([],
                $validator->errors()->first(),
                422
            );
        }

        $user = auth('api')->user();

        foreach($request->category_id as $key => $value){
            UserCategory::create([
                'user_id' => $user->id,
                'category_id'=>$request->category_id[$key],
            ]);
        }
        return $this->success([],'User category added successfully', 200);
        
    }
}
