<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\lead;
use App\Models\User;
use App\Models\branch;
use App\Models\category;
use App\Models\Country;
use App\Models\agency;
use Carbon\Carbon;
use App\Models\activityLog;


class leadcontroller extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $today = Carbon::today();
        $week = Carbon::today()->subDays(7);
        $newlead = lead::where('status', '=', '0')->where('agencyId','=',session('agency'))->get();
        $newleads = lead::where('status', '=', '0')->where('agencyId','=',session('agency'))->orderBy('id', 'desc')->paginate(10);
        $followup = lead::where('status', '=', '1')->where('agencyId','=',session('agency'))->get();
        $closed = lead::where('status', '=', '3')->where('agencyId','=',session('agency'))->get();
        $clients = lead::where('status', '=', '2')->where('agencyId','=',session('agency'))->get();
        $addedToday = lead::where('created_at','=',$today)->where('agencyId','=',session('agency'))->get();
        $lastweek = lead::where('created_at','>=',$week)->where('agencyId','=',session('agency'))->get();
        $category = category::where('agencyId','=',session('agency'))->get();
        $branch = branch::where('agencyId','=',session('agency'))->get();
        $i=0;
        foreach($category as $category){
            $lead = lead::where('category','=',$category->title)->get();
            $i.=$lead->count().",";
         }
        $j="";
        foreach($branch as $branch){
            $lead = lead::where('branch','=',$branch->name)->get();
            $j.=$lead->count().",";
         }
         $leadbranch = lead::where('branch','=','Head Office')->count();
         $j =$leadbranch.",".$j;
        return view('Lead', ['branchData'=>$j,'data'=>$i,'newlead' => $newlead, 'leadlimit' => $newleads, 'followup' => $followup, 'closed' => $closed, 'clients' => $clients,'today'=>$addedToday,'week'=>$lastweek,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function add(Request $req)
    {

        try {
            $lead = new lead();
            $user = lead::where('agencyId','=',session('agency'))->count();
            $user = $user + 1;
            $lead->leadId = $user;
            $lead->firstName = $req->Fname;
            $lead->middleName = $req->Mname;
            $lead->lastName = $req->Lname;
            $lead->userName = session('LoggedIn');
            $lead->sex = $req->sex;
            $lead->dateOfBirth = $req->dob;
            $lead->passportNo = $req->Passport;
            $lead->phoneNumber = $req->phone;
            $lead->emailAddress = $req->email;
            $lead->referredBy = $req->Referred;
            $lead->branch = $req->branch;
            $lead->marketingManager = $req->marketingManager;
            $lead->visaHold = $req->visahold;
            $lead->street = $req->street;
            $lead->district = $req->subrub;
            $lead->state = $req->state;
            $lead->postCode = $req->postcode;
            $lead->country = $req->country;
            $lead->category = $req->category;
            $lead->description = $req->description;
            $lead->Addedby =  session('LoggedIn');
            $lead->assignedTo = "";
            $lead->Note = "";
            $lead->status = 0;
            $lead->active = 0;
            $lead->agencyId = session('agency');
            $lead->save();

            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client added by '.session('LoggedIn');
            $activity->Description = 'Client added.';
            $activity->tableType = '2';
            $activity->logType = '3';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Lead Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while adding Lead!');
        }
    }
    public function assignuser(Request $request)
    {
        $request->validate([
            'id'=>'required|exists:lead,id',
            'assignUsers'=>'required|exists:users,userName',
        ]);

        $lead = lead::find($request->id);
        $user = User::where('userName','=',$request->assignUsers)->where('agencyId','=',session('agency'))->count();
        if($lead->agencyId == session('agency') && $user > 0 ){

        try {
            $lead->assignedTo = $request->assignUsers;
            if ($request->note == "") {
            } else {

                $lead->Note = $request->note;
            }
            if ($request->followupDate == "") {
            } else {
                $lead->followup = $request->followupDate . " " . $request->followupTime;
            }
            $lead->update();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $request->id;
            $activity->subject = 'client assigned to '.$request->assignUsers;
            $activity->Description =    'A client has been assigned to '.$request->assignUsers.' by '.session('LoggedIn').'.<br>
            <b>Assigned Date:</b>'.date('Y/m/d');
            $activity->tableType = '2';
            $activity->logType = '2';
            $activity->logsId = $request->id;
            $activity->save();
            return back()->with('status', 'Lead Assign to ' . $request->assignUsers . ' Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Assigning Users!');
        }
    }else{
        return back();
    }

    }
    public function edit($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){

        return response()->json([
            'status' => 200,
            'lead' => $lead,
        ]);
    }

    }

    public function clientconvert($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){
            try {

                $lead->status = 2;
                $lead->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $lead->id;
                $activity->subject = 'Client status changed by '.session('LoggedIn');
                $activity->Description = 'Client converted to clients.';
                $activity->tableType = '2';
                $activity->logType = '1';
                $activity->logsId = $lead->id;
                $activity->save();
                return back()->with('status', 'Lead converted to client successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Conveting to Client!');
            }
        }else{
            return back();
        }
    }
    public function clientClosed($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){

        try {

            $lead->status = 3;
            $lead->update();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client status changed by '.session('LoggedIn');
            $activity->Description = 'Client converted to closed.';
            $activity->tableType = '2';
            $activity->logType = '1';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Lead converted to closed successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Conveting to closed!');
        }
    }else{
        return back();
    }

    }
    public function clientDelete($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){
        try {


            $lead->delete();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client deleted by '.session('LoggedIn');
            $activity->Description = 'Client Deleted.';
            $activity->tableType = '2';
            $activity->logType = '1';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Client Deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Deleting lient!');
        }
    }else{
        return back();
    }
    }
    public function editclient($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){
        return response()->json([
            'status' => 200,
            'lead' => $lead,
        ]);
    }
    }

    public function updateLead(Request $req)
    {

        $lead = lead::find($req->id);
        if($lead->agencyId == session('agency')){


        try {
            $lead->firstName = $req->Fname;
            $lead->middleName = $req->Mname;
            $lead->lastName = $req->Lname;
            $lead->sex = $req->sex;
            $lead->dateOfBirth = $req->dob;
            $lead->passportNo = $req->Passport;
            $lead->phoneNumber = $req->phone;
            $lead->emailAddress = $req->email;
            $lead->referredBy = $req->Referred;
            $lead->branch = $req->branch;
            $lead->marketingManager = $req->marketingManager;
            $lead->visaHold = $req->visahold;
            $lead->street = $req->street;
            $lead->district = $req->subrub;
            $lead->state = $req->state;
            $lead->postCode = $req->postcode;
            $lead->country = $req->country;
            $lead->category = $req->category;
            $lead->description = $req->description;
            $lead->update();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client updated by '.session('LoggedIn');
            $activity->Description = 'Client updated.';
            $activity->tableType = '2';
            $activity->logType = '3';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Client Updated Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Updating Client!');
        }
    }else{
        return back();
    }
    }
    public function reopenLead($id)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){


        try {
            $lead->status = 0;
            $lead->update();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client opened by '.session('LoggedIn');
            $activity->Description = 'Client opened.';
            $activity->tableType = '2';
            $activity->logType = '1';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Lead Opened Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem While Opening Lead!');
        }
    }else{
        return back();
    }
    }
    public function activeClient($id, $status)
    {
        $lead = lead::find($id);
        if($lead->agencyId == session('agency')){

        $stage = "";
        if($status = 1){
            $stage = "active";
        }else{
            $stage = "deactive";
        }
        $lead->active = $status;
        $lead->update();
        $activity = new activityLog();
        $activity->agencyId = session('agency');
        $activity->clientId = $lead->id;
        $activity->subject = 'Client '.$stage.' by '.session('LoggedIn');
        $activity->Description = 'Client'.$stage.'.';
        $activity->tableType = '2';
        $activity->logType = '1';
        $activity->logsId = $lead->id;
        $activity->save();

        return response()->json([
            'status' => 200,
        ]);
    }
    }
    public function addleadmodal()
    {
        return redirect('lead')->with('show', 'add');
    }
    public function followup(Request $req)
    {
        $lead = lead::find($req->id);
        if($lead->agencyId == session('agency')){

            if ($req->assignUsers != "") {

                $lead->assignedTo = $req->assignUsers;
            }
            if ($req->note != "") {

                $lead->Note = $req->note;
            }
            if ($req->followupDate != "") {

                $lead->followup = $req->followupDate . " " . $req->followupTime;
        }
        $lead->status = 1;
        $lead->category = $req->category;
        $lead->update();
        $activity = new activityLog();
        $activity->agencyId = session('agency');
        $activity->clientId = $lead->id;
        $activity->subject = 'Client status chnaged by '.session('LoggedIn');
        $activity->Description = 'Client Converted to followup.';
        $activity->tableType = '2';
        $activity->logType = '1';
        $activity->logsId = $lead->id;
        $activity->save();
        return back()->with('status', 'Lead added to follow up successfully.');
    }else{
        return back();
    }
    }
    public function leadReport($type, $range)
    {
        $range = explode(",", $range);
        $from = explode('-', $range[0]);
        $from = $from[2] . "-" . $from[0] . "-" . $from[1];
        $to = explode('-', $range[1]);
        $to = $to[2] . "-" . $to[0] . "-" . $to[1];
        if ($type == 'branch') {
            $branch = branch::all();
            $branchDetails = array();
            for ($i = 0; count($branch) > $i; $i++) {

                // return response([$branch->name]);

                $lead = lead::whereBetween('created_at', [$from, $to])->where('branch', '=', $branch[$i]->name)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('branch', '=', $branch[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('branch', '=', $branch[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('branch', '=', $branch[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('branch', '=', $branch[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $branchDetails = array_merge($branchDetails, [$i => ['id' => $branch[$i]->id, 'name' => $branch[$i]->name, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }



            return response()->json([
                'type' => 'branch',
                'branch' => $branchDetails
            ]);
        } elseif ($type == 'category') {
            $category = category::all();
            $categoryDetails = array();
            for ($i = 0; count($category) > $i; $i++) {
                $lead = lead::whereBetween('created_at', [$from, $to])->where('category', '=', $category[$i]->title)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('category', '=', $category[$i]->title)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('category', '=', $category[$i]->title)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('category', '=', $category[$i]->title)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('category', '=', $category[$i]->title)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $categoryDetails = array_merge($categoryDetails, [$i => ['id' => $category[$i]->id, 'title' => $category[$i]->title, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }
            return response()->json([
                'type' => 'category',
                'category' => $categoryDetails
            ]);
        } elseif ($type == 'marketingManager') {
            $marketingManager = User::where('userType', '=', 'Marketing Manager')->where('agencyId','=',session('agency'))->get();
            $marketingManagerDetails = array();
            for ($i = 0; count($marketingManager) > $i; $i++) {
                $lead = lead::whereBetween('created_at', [$from, $to])->where('marketingManager', '=', $marketingManager[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('marketingManager', '=', $marketingManager[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('marketingManager', '=', $marketingManager[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('marketingManager', '=', $marketingManager[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('marketingManager', '=', $marketingManager[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $marketingManagerDetails = array_merge($marketingManagerDetails, [$i => ['id' => $marketingManager[$i]->id, 'userName' => $marketingManager[$i]->userName, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }
            return response()->json([
                'type' => 'marketingManager',
                'marketingManager' => $marketingManagerDetails
            ]);
        } elseif ($type == 'AssignedTo') {
            $assignedTo = User::all();
            $assignedToDetails = array();
            for ($i = 0; count($assignedTo) > $i; $i++) {
                $lead = lead::whereBetween('created_at', [$from, $to])->where('assignedTo', '=', $assignedTo[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('assignedTo', '=', $assignedTo[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('assignedTo', '=', $assignedTo[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('assignedTo', '=', $assignedTo[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('assignedTo', '=', $assignedTo[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $assignedToDetails = array_merge($assignedToDetails, [$i => ['id' => $assignedTo[$i]->id, 'userName' => $assignedTo[$i]->userName, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }
            return response()->json([
                'type' => 'assignedTo',
                'assignedTo' => $assignedToDetails
            ]);
        } elseif ($type == 'Addedby') {
            $Addedby = User::all();
            $AddedbyDetails = array();
            for ($i = 0; count($Addedby) > $i; $i++) {
                $lead = lead::whereBetween('created_at', [$from, $to])->where('Addedby', '=', $Addedby[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('Addedby', '=', $Addedby[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('Addedby', '=', $Addedby[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('Addedby', '=', $Addedby[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('Addedby', '=', $Addedby[$i]->userName)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $AddedbyDetails = array_merge($AddedbyDetails, [$i => ['id' => $Addedby[$i]->id, 'userName' => $Addedby[$i]->userName, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }
            return response()->json([
                'type' => 'Addedby',
                'Addedby' => $AddedbyDetails
            ]);
        } elseif ($type == 'country') {
            $country = Country::all();
            $countryDetails = array();
            for ($i = 0; count($country) > $i; $i++) {
                $lead = lead::whereBetween('created_at', [$from, $to])->where('country', '=', $country[$i]->name)->where('agencyId','=',session('agency'))->get();
                $lead = $lead->count();
                $leadNew = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '0')->where('country', '=', $country[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadNew = $leadNew->count();
                $leadFollowup = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '1')->where('country', '=', $country[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadFollowup = $leadFollowup->count();
                $leadClients = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '2')->where('country', '=', $country[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadClients = $leadClients->count();
                $leadClosed = lead::whereBetween('created_at', [$from, $to])->where('status', '=', '3')->where('country', '=', $country[$i]->name)->where('agencyId','=',session('agency'))->get();
                $leadClosed = $leadClosed->count();
                $countryDetails = array_merge($countryDetails, [$i => ['id' => $country[$i]->id, 'name' => $country[$i]->name, 'added' => $lead, 'newlead' => $leadNew, 'followup' => $leadFollowup, 'clients' => $leadClients, 'closed' => $leadClosed]]);
            }
            return response()->json([
                'type' => 'country',
                'country' => $countryDetails
            ]);
        }
    }
    public function leadReportStatus($range, $branch, $marketing, $added, $stage, $category, $assigned)
    {
        $range = explode(",", $range);
        $from = explode('-', $range[0]);
        $from = $from[2] . "-" . $from[0] . "-" . $from[1];
        $to = explode('-', $range[1]);
        $to = $to[2] . "-" . $to[0] . "-" . $to[1];

        $lead = lead::query();

        if ($branch != 'all') {
            $lead->where('branch', '=', $branch);
        }
        if ($marketing != 'all') {
            $lead->where('marketingManager', '=', $marketing);
        }
        if ($added != 'all') {
            $lead->where('Addedby', '=', $added);
        }
        if ($stage != 'all') {
            $lead->where('status', '=', $stage);
        }
        if ($category != 'all') {
            $lead->where('category', '=', $category);
        }
        if ($assigned != 'all') {
            $lead->where('assignedTo', '=', $assigned);
        }
        $response = $lead->whereBetween('created_at', [$from, $to])->where('agencyId','=',session('agency'))->get();
        return response()->json([
            'status'=>200,
            'lead'=>$response

        ]);
    }
    public function advancedSearch(Request $req){
        $lead = lead::query();
        if(array_search('branch', $req->checkbox) != ""){
         if($req->branch != ""){
            $lead->where('branch','=',$req->branch);
         }
        }
        if(array_search('marketing', $req->checkbox) != ""){
         if($req->marketing != ""){
            $lead->where('marketingManager','=',$req->marketing);
         }
        }
        if(array_search('added', $req->checkbox) != ""){
         if($req->added != ""){
            $lead->where('Addedby','=',$req->added);
         }
        }
        if(array_search('country', $req->checkbox) != ""){
         if($req->country != ""){
            $lead->where('country','=',$req->country);
         }
        }
        if(array_search('category', $req->checkbox) != ""){
         if($req->category != ""){
            $lead->where('category','=',$req->category);
         }
        }
        if(array_search('stage', $req->checkbox) != ""){
         if($req->stage != ""){
            if($req->stage == "unassigned"){
                $lead->where('assignedTo','=',"");
            }else{
                $lead->where('status','=',$req->stage);

            }
         }
        }
        if(array_search('assigned', $req->checkbox) != ""){
         if($req->assigned != ""){
            $lead->where('assignedTo','=',$req->assigned);
         }
        }
        if(array_search('referred', $req->checkbox) != ""){
         if($req->referred != ""){
            $lead->where('referredBy','=',$req->referred);
         }
        }
        if(array_search('addeddate', $req->checkbox) != ""){

         if($req->addedDate != ""){
            $date = explode('-',$req->addedDate);
            $from = $date[0];
            $to = $date[1];
            $lead->whereBetween('created_at',array($from,$to));
         }
        }
        if(array_search('converted', $req->checkbox) != ""){
         if($req->convertedDate != ""){
            $date = explode('-',$req->convertedDate);
            $from = $date[0];
            $to = $date[1];
            $lead->whereBetween('updated_at',array($from,$to));
         }
        }

        if(array_search('followup', $req->checkbox) != ""){
         if($req->followupDate != ""){
            $datefollow = explode('-',$req->followupDate);
            $fromfollow = $datefollow[0];
            $tofollow = $datefollow[1];
            $lead->whereBetween('followup',array($fromfollow,$tofollow));
         }
        }
        if(array_search('visa', $req->checkbox) != ""){
         if($req->visa != ""){
            $datevisa = explode('-',$req->visa);
            $fromvisa = $datevisa[0];
            $tovisa = $datevisa[1];
            $lead->select("lead.*","visa.expiry")->join('visa','lead.id','=','visa.clientId')->whereBetween('lead.followup',array($fromvisa,$tovisa));
         }
        }

        if(array_search('Nogent', $req->checkbox) != ""){
               $lead->select('lead.*','users.userType')->join('users','lead.Addedby','=','users.userName')->where('users.userType','!=','Agent');

           }
        return response()->json([
            'status'=>200,
            'lead'=>$lead->where('agencyId','=',session('agency'))->get(),
        ]);
    }
    public function clickAdvanced(){
        return redirect('lead')->with('clickAdvanced','Open Advanced Search');
    }
    public function clickTracker(){
        return redirect('lead')->with('clickTracker','Open Tracker');
    }
    public function clickReport(){
        return redirect('lead')->with('clickReport','Open Report');
    }
    public function clickAdd(){
        return redirect('lead')->with('clickAdd','Open Add');
    }
    public function Import(){

    }
    public function stagemultiple(Request $req){
        $checkbox = explode(",", $req->checkbox);
        $stage = "";

        for($i = 0; $i<count($checkbox); $i++){
            try{

                $lead = lead::find($checkbox[$i]);
                if($lead->agencyId == session('agency')){
                    if($req->stage == 0){
                        $stage ="New Lead";
                    }else if($req->stage == 1){
                        $stage = "Follow Up";
                    }else if($req->stage == 2){
                        $stage = "Clients";
                    }else if($req->stage == 3){
                        $stage = "Closed";
                    }

                    $lead->status = $req->stage;
                    $lead->update();
                    $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $checkbox[$i];
                $activity->subject = 'client status changed by '.session('LoggedIn');
                $activity->Description =    `client status changed to `.$stage;
                $activity->tableType = '2';
                $activity->logType = '2';
                $activity->logsId = $checkbox[$i];
                $activity->save();

                }

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while converting leads.');
            }
        }
        return back()->with('status','All leads are converted successfully.');
    }
    public function usermultiple(Request $req){
        $checkbox = explode(",", $req->checkbox);
        $stage = "";

        for($i = 0; $i<count($checkbox); $i++){
            try{

                $lead = lead::find($checkbox[$i]);
                if($lead->agencyId == session('agency')){
                    $lead->status = $req->stage;
                    $lead->update();
                    $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $checkbox[$i];
                $activity->subject = 'client assigned to '.$req->user;
                $activity->Description =    'A client has been assigned to '.$req->user.' by '.session('LoggedIn').'.<br>
                <b>Assigned Date:</b>'.date('Y/m/d');
                $activity->tableType = '2';
                $activity->logType = '2';
                $activity->logsId = $checkbox[$i];
                $activity->save();

                }

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while assigning leads.');
            }
        }
        return back()->with('status','All leads are assigned successfully.');
    }
    public function branchmultiple(Request $req){
        $checkbox = explode(",", $req->checkbox);
        $stage = "";

        for($i = 0; $i<count($checkbox); $i++){
            try{

                $lead = lead::find($checkbox[$i]);
                if($lead->agencyId == session('agency')){
                    $lead->branch = $req->branch;
                    $lead->update();
                    $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $checkbox[$i];
                $activity->subject = 'client branch changed by '.session('LoggedIn');
                $activity->Description = 'client branch changed to '.$req->branch;
                $activity->tableType = '2';
                $activity->logType = '2';
                $activity->logsId = $checkbox[$i];
                $activity->save();

                }

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while converting leads.');
            }
        }
        return back()->with('status','All leads are converted successfully.');
    }

}
