<?php

namespace App\Http\Controllers\Api\FAQ;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    use ApiResponse;

    public function index(){
        $data=Faq::where('status','active')->orderBy('id','desc')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'FAQ list', 200);
    }
}
