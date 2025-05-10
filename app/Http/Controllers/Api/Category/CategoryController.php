<?php

namespace App\Http\Controllers\Api\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponse;

    public function index(){
        $categories=Category::where('status','active')->get();

        if($categories->isEmpty()){
            return $this->error([], 'Category not found', 404);
        }
        return $this->success($categories, 'Category retrieved successfully',200);
    }
}
