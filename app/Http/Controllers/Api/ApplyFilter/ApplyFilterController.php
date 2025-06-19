<?php

namespace App\Http\Controllers\Api\ApplyFilter;

use App\Http\Controllers\Controller;
use App\Models\ClassManagement;
use App\Models\ConflictWithColleague;
use App\Models\Curriculum;
use App\Models\ManagingStress;
use App\Models\ParentCommunication;
use App\Models\WorkLifeBalance;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ApplyFilterController extends Controller
{
    use ApiResponse;



    public function get_apply_filter(){
        $classManagements=ClassManagement::where('status','active')->orderBy('created_at')->get();
        if($classManagements->isEmpty()){
            return $this->error([],'Class management Data not found', 404);
        }

        $conflictWithColleagues=ConflictWithColleague::where('status','active')->orderBy('created_at')->get();
        if($conflictWithColleagues->isEmpty()){
            return $this->error([],'Conflict With Colleague not found', 404);
        }

        $curriculums=Curriculum::where('status','active')->get();
        if($curriculums->isEmpty()){
            return $this->error([],'curriculums not found', 404);
        }


        $managingStresses=ManagingStress::where('status','active')->orderBy('created_at')->get();
        if($managingStresses->isEmpty()){
            return $this->error([],'ManagingStresses not found', 404);
        }

        $parentCommunications=ParentCommunication::where('status','active')->orderBy('created_at')->get();
        if($parentCommunications->isEmpty()){
            return $this->error([],'Parent communication not found', 404);
        }


        $workLifeBalances=WorkLifeBalance::where('status','active')->orderBy('created_at')->get();
        if($workLifeBalances->isEmpty()){
            return $this->error([],'Data not found', 404);
        }


        $applyFilter=[
            'classManagements'=>$classManagements,
            'conflictWithColleagues'=>$conflictWithColleagues,
            'curriculums'=>$curriculums,
            'managingStresses'=>$managingStresses,
            'parentCommunications'=>$parentCommunications,
            'workLifeBalances'=>$workLifeBalances,
        ];

        return $this->success($applyFilter,'Apply filter data.',200);
    }
}
