<?php

namespace App\Http\Controllers\Web\Backend\GradeTeach;


use Illuminate\Http\Request;
use App\Models\GradeTeach;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class GradeTeachController extends Controller
{
    //

    public function index(Request $request){
        if($request->ajax()){
            $data=GradeTeach::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title',function($data){
                    $title       = $data->title;
                    $class_title = strlen($title) > 100 ? substr($title, 0, 100) . '...' : $title;
                    return '<p>' . $class_title . '</p>';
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
                              <a href="' . route('admin.grade_teach.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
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
        return view('backend.layouts.grade_teach.index');
    }

    public  function create(){
        return view('backend.layouts.grade_teach.create');
    }

    public function store(Request $request){
        $validate=$request->validate([
            'title'=> 'required|string',
        ]);
        GradeTeach::create($validate);
        return to_route('admin.grade_teach.index')->with('t-success','grade teach sreated successfully');
    }

    public function edit($id){
        $data = GradeTeach::find($id);
        return view('backend.layouts.grade_teach.edit',compact('data'));
    }

    public function update(Request $request, $id){
        $validate=$request->validate([
            'title'=> 'required|string',
        ]);
        $gradeteach=GradeTeach::findOrFail($id);
        $gradeteach->update($validate);
        return to_route('admin.grade_teach.index')->with('t-success','grade teach updated successfully');
    }

    public function destroy($id){
         $data=GradeTeach::findOrFail($id);
         $data->delete();
        return response()->json([
            'status' => 200,
            'message' => 'grade teach deleted Successfully'

        ]);
    }


    public function statusChange($id){
        $data=GradeTeach::findOrFail($id);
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
        // $data->update(['status' => $status]);
       
    }
}
