<?php

namespace App\Http\Controllers\Web\Backend\ConflictWithColeague;

use Illuminate\Http\Request;
use App\Models\ConflictWithColeague;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class ConflictWithColeagueController extends Controller
{
    //

    public function index(Request $request){
        if($request->ajax()){
            $data=ConflictWithColeague::latest();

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
                              <a href="' . route('admin.conflict_with_coleague.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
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
        return view('backend.layouts.conflict_with_coleague.index');
    }

    public  function create(){
        return view('backend.layouts.conflict_with_coleague.create');
    }

    public function store(Request $request){
        $validate=$request->validate([
            'title'=> 'required|string',
        ]);
        ConflictWithColeague::create($validate);
        return to_route('admin.conflict_with_coleague.index')->with('success','conflict with oleague sreated successfully');
    }

    public function edit($id){
        $data = ConflictWithColeague::find($id);
        return view('backend.layouts.conflict_with_coleague.edit',compact('data'));
    }

    public function update(Request $request, $id){
        $validate=$request->validate([
            'title'=> 'required|string',
        ]);
        ConflictWithColeague::find($id)->update($validate);
        return to_route('admin.conflict_with_coleague.index')->with('success','conflict with oleague updated successfully');
    }

    public function destroy($id){
         $data=ConflictWithColeague::findOrFail($id);
         $data->delete();
        return response()->json([
            'status' => 200,
            'message' => 'conflict with oleague deleted Successfully'

        ]);
    }


    public function statusChange($id){
        $data=ConflictWithColeague::find($id);
        $staus = $data->status == 'active' ? 'inactive' : 'active';
        $data->update(['status' => $staus]);
        return response()->json([
            'status' => 200,
            'message' => 'conflict with oleague status Changed Successfully'
        ]);
    }
}
