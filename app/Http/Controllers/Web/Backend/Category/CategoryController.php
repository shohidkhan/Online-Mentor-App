<?php

namespace App\Http\Controllers\Web\Backend\Category;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    //

    public function index(Request $request){
        if($request->ajax()){
            $data=Category::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title',function($data){
                    $name       = $data->name;
                    $class_name = strlen($name) > 100 ? substr($name, 0, 100) . '...' : $name;
                    return '<p>' . $class_name . '</p>';
                })
                ->addColumn('status',function($data){
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';
                    return $status;
                })
                ->addColumn('action',function($data){
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="' . route('admin.category.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['title', 'status', 'action'])
                ->make();
        }
        return view('backend.layouts.category.index');
    }

    public  function create(){
        return view('backend.layouts.category.create');
    }

    public function store(Request $request){
        $validate=$request->validate([
            'name'=> 'required|string',
        ]);
        Category::create($validate);
        return to_route('admin.category.index')->with('t-success','category reated successfully');
    }

    public function edit($id){
        $data = Category::find($id);
        return view('backend.layouts.category.edit',compact('data'));
    }

    public function update(Request $request, $id){
        $validate=$request->validate([
            'name'=> 'required|string',
        ]);
        Category::find($id)->update($validate);
        return to_route('admin.category.index')->with('t-success','category updated successfully');
    }

    public function destroy($id){
         $data=Category::findOrFail($id);
         $data->delete();
        return response()->json([
            'status' => 200,
            'message' => 'category deleted Successfully'

        ]);
    }


    public function statusChange($id){
        $data=Category::find($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }
}
