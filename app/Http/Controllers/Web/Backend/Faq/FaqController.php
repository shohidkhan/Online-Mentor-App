<?php

namespace App\Http\Controllers\Web\Backend\Faq;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{
    //

    public function index(Request $request){
        if($request->ajax()){
            $data=Faq::latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('question',function($data){
                    $question       = $data->question;
                    $class_question = strlen($question) > 100 ? substr($question, 0, 100) . '...' : $question;
                    return '<p>' . $class_question . '</p>';
                })
                ->addColumn('answer',function($data){
                    $answer       = $data->answer;
                    $class_answer = strlen($answer) > 100 ? substr($answer, 0, 100) . '...' : $answer;
                    return '<p>' . $class_answer . '</p>';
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
                              <a href="' . route('admin.faq.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="btn btn-danger text-white" title="Delete">
                              <i class="bi bi-trash"></i>
                            </a>
                            </div>';
                })
                ->rawColumns(['question','answer','status','action'])
                ->make();
        }
        return view('backend.layouts.faq.index');
    }

    public  function create(){
        return view('backend.layouts.faq.create');
    }

    public function store(Request $request){
        $validate=$request->validate([
            'question'=> 'required|string',
            'answer'=> 'required|string',
        ]);
        Faq::create($validate);
        return to_route('admin.faq.index')->with('t-success','Faq sreated successfully');
    }

    public function edit($id){
        $data = Faq::find($id);
        return view('backend.layouts.faq.edit',compact('data'));
    }

    public function update(Request $request, $id){
        $validate=$request->validate([
            'question'=> 'required|string',
            'answer'=> 'required|string',
        ]);
        $Faq=Faq::findOrFail($id);
        $Faq->update($validate);
        return to_route('admin.faq.index')->with('t-success','Faq updated successfully');
    }

    public function destroy($id){
         $data=Faq::findOrFail($id);
         $data->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Faq deleted Successfully'

        ]);
    }


    public function statusChange($id){
        $data=Faq::findOrFail($id);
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
