<?php

namespace App\Http\Controllers\Api\FAQ;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    //

    public function index(){
        $data=Faq::where('status','active')->orderBy('id','desc')->get();
        return response()->json([
            'status' => true,
            'message' => 'FAQ data',
            'data' => $data
        ]);
    }
}
