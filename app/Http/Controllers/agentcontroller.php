<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\agent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\application;
use Illuminate\Support\Carbon;
use App\Models\agency;
use App\Models\activityLog;


class agentcontroller extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $agent = agent::where('agencyId', '=', session('agency'))->get();
        return view('agents', ['agent' => $agent, 'AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function add(Request $req)
    {
        $req->validate([
            'name'=>'required',
            'phone'=>'required|numeric|min:10',
            'email'=>'required|email',
            'website'=>'required|url',
            'commission'=>'required|numeric|min:1|max:100',
            'branch'=>'required',
            'street'=>'required',
            'postcode'=>'required',
            'subrub'=>'required',
            'state'=>'required',
            'country'=>'required',
            
        ]);
        try {
            $agent = new agent();
            $agent->name = $req->name;
            $agent->phone = $req->phone;
            $agent->email = $req->email;
            $agent->website = $req->website;
            $agent->commission = $req->commission;
            $agent->branch = $req->branch;
            $agent->street = $req->street;
            $agent->subrub = $req->subrub;
            $agent->state = $req->state;
            $agent->postcode = $req->postcode;
            $agent->country = $req->country;
            $agent->invoice = $req->invoice;
            $agent->addedBy = session('LoggedIn');
            $agent->agencyId = session('agency');
            $agent->description = $req->description;
            $agent->save();
            return back()->with('status', 'Agent added successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Adding Agent!');
        }
    }
    public function delete($id)
    {
        $agent = agent::find($id);
        $user = User::where('userName', '=', $agent->linkeduser);
        if ($agent->linkeduser != "" || $agent->linkeduser != null) {
            $user->delete();
        }
        try {
            $agent->delete();
            return back()->with('status', 'Agent Deleted Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Deleting Agent!');
        }
    }
    public function edit($id)
    {
        $agent = agent::find($id);
        return response()->json([
            'status' => 200,
            'agent' => $agent,
        ]);
    }
    public function update(Request $req)
    {
        $req->validate([
            'id'=>'required|exists:agent,id',
            'nameEdit'=>'required',
            'phoneEdit'=>'required|numeric|min:10',
            'emailEdit'=>'required|email',
            'websiteEdit'=>'required|url',
            'commissionEdit'=>'required|numeric|min:1|max:100',
            'branchEdit'=>'required',
            'streetEdit'=>'required',
            'postcodeEdit'=>'required',
            'subrubEdit'=>'required',
            'stateEdit'=>'required',
            'countryEdit'=>'required',
        ]);
        $agent = agent::find($req->id);
        try {
            $agent->name = $req->name;
            $agent->phone = $req->phone;
            $agent->email = $req->email;
            $agent->website = $req->website;
            $agent->commission = $req->commission;
            $agent->branch = $req->branch;
            $agent->street = $req->street;
            $agent->subrub = $req->subrub;
            $agent->state = $req->state;
            $agent->postcode = $req->postcode;
            $agent->country = $req->country;
            $agent->invoice = $req->invoice;
            $agent->description = $req->description;
            $agent->update();
            return back()->with('status', 'Agent Updated successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while updating Agent!');
        }
    // }else{
    //     return back()->with('status', 'Their is a problem while updating Agent!'); 
    // }
    }
    public function addaccounts(Request $req)
    {
        $agency = agency::find(session('agency'));
        $checkuser = User::where('agencyId', '=', session('agency'))->count();
        if ($checkuser < $agency->userLimit) {
           
            $users = new User();
            $agent = agent::find($req->id);
            try {
                $users->firstName = $req->Fname;
                $users->middleName = $req->Mname;
                $users->lastName = $req->Lname;
                $users->userName = $req->username;
                $users->password = Hash::make($req->password);
                $users->email = $req->email;
                $users->sex = $req->sex;
                $users->userid = $checkuser + 1;
                $users->userType = "Agent";
                $users->street = $req->street;
                $users->district = $req->district;
                $users->state = $req->state;
                $users->postCode = $req->postcode;
                $users->country = $req->country;
                $users->phoneNumber = $req->phone;
                $users->agencyId = session('agency');
                $users->save();
                // for updating linked user
                $agent->linkeduser = $req->username;
                $agent->update();
                return back()->with('status', 'User Added Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while addding user.');
            }
        } else {
            return back()->with('status', 'User Limit Reached. Purchase extra users to create user.');
        }
    }
    public function dashboard()
    {
        $recent = activityLog::select('activity_log.*')->where('activity_log.tableType','=','3')->join('application','activity_log.logsId','=','application.id')->where('application.subAgent','!=',"")->orWhere('application.superAgent','!=','')->where('application.agencyId', '=', session('agency'))->limit(5)->orderBy('activity_log.id','Desc')->get();
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $agent = agent::where('agencyId', '=', session('agency'))->get();
        $application = application::where('superAgent', '!=', '')->orWhere('subAgent', '!=', '')->where('agencyId','=',session('agency'))->get();
        $details = array();
        $i = 0;
        foreach ($agent as $agent) {

            $applicationsAgent = application::where('superAgent', '=', $agent->id)->orWhere('subAgent', '=', $agent->id)->get();
            $totalApplication = $applicationsAgent->count();
            $coeIssued = $applicationsAgent->where('stage', '=', '4')->count();
            $enrolled = $applicationsAgent->where('stage', '=', '5')->count();

            $applicationThisMonth = $applicationsAgent->whereBetween('created_at', [carbon::today(), carbon::now()->month()])->count();
            $details = array_merge($details, [$i => ['id' => $agent->id, 'name' => $agent->name, 'TotalApplication' => $totalApplication, 'coeIssued' => $coeIssued, 'enrolled' => $enrolled, 'branch' => $agent->branch, 'AppThisMonth' => $applicationThisMonth]]);
            $i++;
        }
        // echo json_encode($details);
        return view('agent-dashboard', ['application' => $application, 'agentSummary' => $details, 'AuthUser' => $AuthUser[0], 'Agency' => $Agency,'recent'=>$recent]);
    }
    public function load( Request $req){
        $activity = activityLog::select('activity_log.*')->where('activity_log.tableType','=','3')->join('application','activity_log.logsId','=','application.id')->where('application.subAgent','!=',"")->orWhere('application.superAgent','!=','')->where('application.agencyId', '=', session('agency'))->where('activity_log.id','<',$req->id)->orderBy('activity_log.id','DESC')->limit(5)->get();
        return response()->json($activity);

    }
}
