<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\agency;
use App\Models\agent;
use App\Models\location;
use App\Models\Institute;
use App\Models\application;
use App\Models\branch;
use Illuminate\Http\Request;
use App\Models\InstituteIntake;
use App\Models\InstituteCources;
use App\Models\InstituteRequirements;
use App\Models\activityLog;
use App\Models\instituteLocation;


class applicationcontroller extends Controller
{
    public function index()

    {
        $today = date('Y-m-d H:i:s');
        $dateafterMonth = strtotime("+31days", strtotime($today));
        $dateafterMonth = date('Y-m-d H:i:s', $dateafterMonth);
        $courseCompletion = application::select('application.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber','institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->whereBetween('application.finishDate',[$today,$dateafterMonth])->where('application.agencyId', '=', session('agency'))->get();
        $upcoming = application::select('application.*', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber','institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->whereBetween('application.intake',[$today,$dateafterMonth])->where('application.agencyId', '=', session('agency'))->get();
        $recent = activityLog::where('tableType','=','3')->where('agencyId', '=', session('agency'))->limit(5)->orderBy('id','Desc')->get();
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $tobeApplied = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '0')->where('application.agencyId', '=', session('agency'))->get();
        $offerProcessing = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '1')->where('application.agencyId', '=', session('agency'))->get();
        $offerIssued = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '2')->where('application.agencyId', '=', session('agency'))->get();
        $coeProcessing = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '3')->where('application.agencyId', '=', session('agency'))->get();
        $coeIssued = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '4')->where('application.agencyId', '=', session('agency'))->get();
        $enrolled = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '5')->where('application.agencyId', '=', session('agency'))->get();
        $completed = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '6')->where('application.agencyId', '=', session('agency'))->get();
        $closed = application::select('application.*', 'lead.firstName', 'lead.branch', 'lead.middleName', 'lead.lastName', 'lead.phoneNumber', 'lead.emailAddress', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id')->where('stage', '=', '7')->where('application.agencyId', '=', session('agency'))->get();
        return view('application', ['applied' => $tobeApplied, 'offerProcessing' => $offerProcessing, 'offerIssued' => $offerIssued, 'coeProcessing' => $coeProcessing, 'coeIssued' => $coeIssued, 'enrolled' => $enrolled, 'completed' => $completed, 'closed' => $closed, 'AuthUser' => $AuthUser, 'Agency' => $Agency,'recent'=>$recent,'upcoming'=>$upcoming,'completion'=>$courseCompletion]);
    }
    public function report(Request $req)
    {
        $addedDate = explode('-', $req->addedupdated);
        if ($req->reportselect == "institutes") {
            $institute = Institute::where('agencyId', '=', session('agency'))->get();
            $responseinstitute = [];
            for ($i = 0; $i < $institute->count(); $i++) {
                $application = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->count();
                $application0 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
                $application1 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
                $application2 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
                $application3 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
                $application4 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
                $application5 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
                $application7 = application::select('application.*')->where('application.instuteId', '=', $institute[$i]->id)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();

                $responseinstitute = array_merge($responseinstitute, [$i => ['id' => $institute[$i]->id, 'name' => $institute[$i]->name, 'total' => $application, 'applied' => $application0, 'offerprocessing' => $application1, 'offerreceived' => $application2, 'coeprocessing' => $application3, 'coereceived' => $application4, 'enrolled' => $application5, 'cancelled' => $application7]]);
                //   $responseinstitute = array_merge($responseinstitute,[$i=>['id'=>$institute[$i]->id,'name'=>$institute[$i]->name,'total'=>$application]]);
            }
            return response()->json($responseinstitute);
        } elseif ($req->reportselect == "branch") {



            $branch = branch::where('agencyId', '=', session('agency'))->get();

            $applicationHead = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'));
            $applicationHead0 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
            $applicationHead1 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
            $applicationHead2 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
            $applicationHead3 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
            $applicationHead4 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
            $applicationHead5 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
            $applicationHead7 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', 'like', '%Head Office%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();
            $response = [0 => ['id' => 0, 'name' => 'Head Office', 'total' => $applicationHead->count(), 'applied' => $applicationHead0, 'offerprocessing' => $applicationHead1, 'offerreceived' => $applicationHead2, 'coeprocessing' => $applicationHead3, 'coereceived' => $applicationHead4, 'enrolled' => $applicationHead5, 'cancelled' => $applicationHead7]];
            for ($i = 0; $i < $branch->count(); $i++) {
                $application = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'));
                $application0 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
                $application1 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
                $application2 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
                $application3 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
                $application4 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
                $application5 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
                $application7 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();
                $response = array_merge($response, [$i + 1 => ['id' => $branch[$i]->id, 'name' => $branch[$i]->name, 'total' => $application->count(), 'applied' => $application0, 'offerprocessing' => $application1, 'offerreceived' => $application2, 'coeprocessing' => $application3, 'coereceived' => $application4, 'enrolled' => $application5, 'cancelled' => $application7]]);
            }
            return response()->json($response);
        } elseif ($req->reportselect == "marketingManager") {
            $user = User::where('userType', '=', 'Marketing Manager')->where('agencyId', '=', session('agency'))->get();
            $response = [];
            for ($i = 0; $i < $user->count(); $i++) {
                $application = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'));
                $application0 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
                $application1 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
                $application2 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
                $application3 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
                $application4 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
                $application5 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
                $application7 = application::select('application.*')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();
                $response = array_merge($response, [$i + 1 => ['id' => $user[$i]->id, 'name' => $user[$i]->userName, 'total' => $application->count(), 'applied' => $application0, 'offerprocessing' => $application1, 'offerreceived' => $application2, 'coeprocessing' => $application3, 'coereceived' => $application4, 'enrolled' => $application5, 'cancelled' => $application7]]);
            }
            return response()->json($response);
        } elseif ($req->reportselect == "AssignedTo") {
            $user = User::where('userType', '!=', 'Marketing Manager')->where('agencyId', '=', session('agency'))->get();
            $response = [];
            for ($i = 0; $i < $user->count(); $i++) {
                $application = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'));
                $application0 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
                $application1 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
                $application2 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
                $application3 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
                $application4 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
                $application5 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
                $application7 = application::select('application.*')->where('application.assignUser', '=', $user[$i]->userName)->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();
                $response = array_merge($response, [$i + 1 => ['id' => $user[$i]->id, 'name' => $user[$i]->userName, 'total' => $application->count(), 'applied' => $application0, 'offerprocessing' => $application1, 'offerreceived' => $application2, 'coeprocessing' => $application3, 'coereceived' => $application4, 'enrolled' => $application5, 'cancelled' => $application7]]);
            }
            return response()->json($response);
        } elseif ($req->reportselect == "subagent") {
            $user = agent::where('agencyId', '=', session('agency'))->get();
            $response = [];
            for ($i = 0; $i < $user->count(); $i++) {
                $application = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'));
                $application0 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '0')->count();
                $application1 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '1')->count();
                $application2 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '2')->count();
                $application3 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '3')->count();
                $application4 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '4')->count();
                $application5 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '5')->count();
                $application7 = application::select('application.*')->where('application.subAgent', 'LIKE', '%' . $user[$i]->id . '%')->whereBetween('application.updated_at', [strtotime($addedDate[0]), strtotime($addedDate[1])])->where('application.agencyId', '=', session('agency'))->where('application.stage', '=', '7')->count();
                $response = array_merge($response, [$i + 1 => ['id' => $user[$i]->id, 'name' => $user[$i]->name, 'total' => $application->count(), 'applied' => $application0, 'offerprocessing' => $application1, 'offerreceived' => $application2, 'coeprocessing' => $application3, 'coereceived' => $application4, 'enrolled' => $application5, 'cancelled' => $application7]]);
            }
            return response()->json($response);
        } elseif ($req->reportselect == "status") {
            $application = application::query();
            $application->select('application.*','lead.branch','lead.firstName','lead.middleName','lead.lastName','lead.marketingManager','institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes','application.instuteId','institutes.id');
            if (!empty($req->branch)) {
                $application->whereIn('lead.branch', $req->branch);

            }
            if (!empty($req->stage)) {

                $application->where('application.stage', '=', $req->stage);
            }
            if (!empty($req->collage)) {

                    $application->whereIn('application.instuteId',  $req->collage);

            }
            if (!empty($req->course)) {

                $application->where('application.course', 'LIKE', '%' . $req->course . '%');
            }
            if (!empty($req->added)) {

                    $application->whereIn('application.added', $req->added);

            }
            if (!empty($req->client)) {

                    $application->whereIn('application.clientId', $req->client);

            }
            if (!empty($req->intake)) {
                $intakedate = explode('-', $req->intake);
                $application->whereBetween('application.intake', [$intakedate[0], $intakedate[1]]);
            }
            if (!empty($req->finish)) {
                $finishdate = explode('-', $req->finish);
                $application->whereBetween('application.finishDate', [$finishdate[0], $finishdate[1]]);
            }
            if (!empty($req->subagent)) {
                $application->whereIn('application.subAgent', $req->subagent);

            }
            if (!empty($req->superagent)) {
                $application->whereIn('application.superAgent', $req->superagent);

            }
            if (!empty($req->marketing)) {

                    $application->whereIn('lead.marketingManager', $req->marketing);

            }
            if (!empty($req->assigned)) {

                    $application->whereIn('appplication.assignUser', $req->assigned);

            }

            return response()->json($application->whereBetween('application.updated_at',[$addedDate[0],$addedDate[1]])->where('application.agencyId', '=', session('agency'))->get());
        }
    }
    public function load( Request $req){
        $activity = activityLog::where('tableType','=','3')->where('agencyId','=',session('agency'))->where('id','<',$req->id)->orderBy('id','DESC')->limit(5)->get();
        return response()->json($activity);

    }

    public function fetchInstitue($id)
    {
        $institute = Institute::find($id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){


                $location = instituteLocation::where('instituteId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $intake = InstituteIntake::where('institueId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $course = InstituteCources::where('instituteId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $requirement = InstituteRequirements::where('instituteId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                return response()->json([
                    'status' => 200,
                    'intake' => $intake,
                    'course' => $course,
                    'requirement' => $requirement,
                    'location' => $location
            ]);
        }
        }
    }
    public function add(Request $req)
    {
        $req->validate([
            'clientId' => 'required',
            'institute' => 'required',
            'course' => 'required',
            'intake' => 'required',
            'location' => 'required',
        ]);
        try {
            $application = new application();
            $application->clientId = $req->clientId;
            $application->instuteId = $req->institute;
            $application->course = $req->course;
            $application->intake = $req->intake;
            $application->subAgent = $req->subAgent;
            $application->superAgent = $req->supAgent;
            $application->instituteLocation = $req->location;
            $application->finishDate = $req->finishDate;
            $application->tutionFee = $req->tutionFee;
            $application->studentId = $req->studentId;
            $application->assignUser = $req->assignUser;
            if ($req->destination != null) {
                $checklist = array_filter($req->destination);
                $checklist = implode(",", $checklist);
                $application->checklist = $checklist;
            }
            $application->added = session('LoggedIn');
            $application->agencyId = session('agency');
            $application->stage = 0;
            $application->save();

            return back()->with('status', 'Application Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while adding application.');
        }
    }
    public function edit($id)
    {
        $application = application::find($id);
        if($application->count() > 0){

            if ($application->agencyId == session('agency')) {

                return response()->json([
                    'status' => 200,
                    'application' => $application
                ]);
            }
        }
    }
    public function update(Request $req)
    {
        $req->validate([
            'clientId' => 'required',
            'institute' => 'required',
            'course' => 'required',
            'intake' => 'required',
            'location' => 'required',
        ]);


        $application = application::find($req->id);
        if ($application->agencyId == session('agency')) {
            try {
                $application->clientId = $req->clientId;
                $application->instuteId = $req->institute;
                $application->course = $req->course;
                $application->intake = $req->intake;
                $application->subAgent = $req->subAgent;
                $application->superAgent = $req->supAgent;
                $application->instituteLocation = $req->location;
                $application->finishDate = $req->finishDate;
                $application->tutionFee = $req->tutionFee;
                $application->studentId = $req->studentId;
                $application->assignUser = $req->assignUser;
                $application->update();

                return back()->with('status', 'Application Updated Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while updating application.');
            }
        } else {
            return back();
        }
    }
    public function assignUser(Request $req)
    {
        $application = application::find($req->id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {
            try {
                $application->assignUser = $req->assignUsers;
                $application->update();
                $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $application->clientId;
            $activity->subject = 'Application assigned to '.$req->assignUsers;
            $activity->Description =    'An application has been assigned to '.$req->assignUsers.' by '.session('LoggedIn').'.<br>
            <b>Assigned Date:</b>'.date('Y/m/d');
            $activity->tableType = '3';
            $activity->logType = '2';
            $activity->logsId = $req->id;
            $activity->save();

                return back()->with('status', 'User Assigned Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Assigning User.');
            }
        } else {
            return back();
        }
    }else{
        return back();
    }
    }
    public function convertclosed($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 7;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Closed.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to closed Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to closed.');
            }
        } else {
            return back();
        }}else{
            return back();
        }
    }
    public function convertNew($id)
    {

        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 0;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Enquiry.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application Reopened Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Reopening Application.');
            }
        } else {
            return back();
        }}else{
            return back();
        }
    }
    public function convertoffer($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 1;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Offer letter processing.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to offer letter processing Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to offer letter processing.');
            }
        } else {
            return back();
        }
    }else{
        return back();
    }
    }
    public function convertofferissued($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 2;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Offer Letter Issued.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to offer letter issued Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to offer letter issued.');
            }
        } else {
            return back();
        }
    }else{
        return back();
    }
    }
    public function convertcoe($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 3;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Coe Processing.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to COE processing Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to COE processing.');
            }
        } else {
            return back();
        }
    }else{
        return back();
    }
    }
    public function convertcoeissued($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 4;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Coe Issued.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to COE Issued Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to COE Issued.');
            }
        } else {
            return back();
        }}else{
            return back();
        }
    }
    public function convertenrolled($id)
    {
        $application = application::find($id);
        if($application->count() > 0){
        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 5;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Enrolled.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();

                return back()->with('status', 'Application converted to Enrolled Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to Enrolled.');
            }
        } else {
            return back();
        }}else{
            return back();
        }
    }
    public function convertcompleted($id)
    {
        $application = application::find($id);
        if($application->count() > 0){

        if ($application->agencyId == session('agency')) {

            try {
                $application->stage = 6;
                $application->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $application->clientId;
                $activity->subject = ' Application status changed by '.session('LoggedIn');
                $activity->Description = 'An application converted to Completed.';
                $activity->tableType = '3';
                $activity->logType = '1';
                $activity->logsId = $application->id;
                $activity->save();
                return back()->with('status', 'Application converted to Completed Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Converting to Completed.');
            }
        } else {
            return back();
        }}else{
            return back();
        }
    }
    public function advanceSearch(Request $req)
    {
        $application = application::query();
        if (array_search('assign', $req->checkbox) != "") {
            if ($req->assigned != "") {
                $application->where('assignUser', '=', $req->assign);
            }
        }
        if (array_search('client', $req->checkbox) != "") {
            if ($req->client != "") {
                $application->where('clientId', '=', $req->client);
            }
        }
        if (array_search('added', $req->checkbox) != "") {
            if ($req->added != "") {
                $application->where('added', '=', $req->added);
            }
        }
        if (array_search('course', $req->checkbox) != "") {
            if ($req->course != "") {
                $application->where('course', 'like', '%' . $req->course . '%');
            }
        }
        if (array_search('collage', $req->checkbox) != "") {
            if ($req->collage != "") {
                $application->where('instuteId', '=', $req->collage);
            }
        }
        if (array_search('status', $req->checkbox) != "") {
            if ($req->status != "") {
                $application->where('stage', '=', $req->status);
            }
        }
        if (array_search('branch', $req->checkbox) != "") {
            if ($req->branch != "") {
                $application->select('application.*', 'lead.branch', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber', 'lead.dateOfBirth')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.branch', '=', $req->branch);
            }
        }
        if (array_search('marketing', $req->checkbox) != "") {
            if ($req->marketing != "") {
                $application->select('application.*', 'lead.marketingManager', 'lead.branch', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber', 'lead.dateOfBirth')->join('lead', 'application.clientId', '=', 'lead.id')->where('lead.marketingManager', '=', $req->marketing);
            }
        }
        if (array_search('intake', $req->checkbox) != "") {
            if ($req->intake != "") {
                $dateapplication = explode('-', $req->intake);
                $fromapplication = $dateapplication[0];
                $toapplication = $dateapplication[1];
                $application->whereBetween('intake', [$fromapplication, $toapplication]);
            }
        }
        if (array_search('finish', $req->checkbox) != "") {
            if ($req->finish != "") {
                $dateapplication = explode('-', $req->finish);
                $fromapplication = $dateapplication[0];
                $toapplication = $dateapplication[1];
                $application->whereBetween('finishDate', [$fromapplication, $toapplication]);
            }
        }
        if (array_search('super', $req->checkbox) != "") {
            if (!empty($req->super)) {
                foreach ($req->super as $super) {
                    $application->orWhere('superAgent', '=', $super);
                }
            }
        }
        if (array_search('sub', $req->checkbox) != "") {
            if (!empty($req->sub)) {
                foreach ($req->sub as $sub) {
                    $application->orWhere('subAgent', '=', $super);
                }
            }
        }
        if (array_search('branch', $req->checkbox) != "" || array_search('marketing', $req->checkbox) != "") {
            // if($req->branch == "" || $req->marketing == ""){
            //     $application->select('application.*', 'lead.branch', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber','lead.dateOfBirth','institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes','application.instuteId','=','institutes.id');
            // }


        } else {

            $application->select('application.*', 'lead.branch', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber', 'lead.dateOfBirth', 'institutes.name')->join('lead', 'application.clientId', '=', 'lead.id')->join('institutes', 'application.instuteId', '=', 'institutes.id');
        }


        return response()->json([
            'status' => 200,
            'application' => $application->where('application.agencyId', '=', session('agency'))->get(),
        ]);
    }
    public function openadd(){
        return redirect('/application')->with('add','test');
    }
    public function opentracker(){
        return redirect('/application')->withInput(['tab' => 'applicationTracker']);
    }
    public function openreport(){
        return redirect('/application')->with('add','applicationReport');
    }
    public function openadvanced(){
        return redirect('/application')->with('add','AdvanceSearch');
    }
}
