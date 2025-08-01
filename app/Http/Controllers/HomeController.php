<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\lead;
use App\Models\task;
use App\Models\User;
use App\Models\visa;
use App\Models\event;
use App\Models\agency;
use App\Models\category;
use App\Models\activityLog;
use App\Models\application;
use Illuminate\Http\Request;




class HomeController extends Controller
{
    public function fetchEvent($start,$end){
        $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $start." 00:00:00");
        $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $end." 23:59:59");
        $event = event::whereBetween('startDate',array($startDate,$endDate))->where('assignTo','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->get();
        $main = "";
        foreach($event as $event){
            $date = date_create($event->startDate);
            $new_hour = Carbon::parse($date)->addHours($event->hour);
            $main .= "<div class='col'>
                                                    <div class='d-flex flex-row justify-content-between align-items-center bg-light'
                                                        style='height: 40px;'>
                                                        <h5>".date_format($date,"l")."</h5>
                                                        <h5>".date_format($date,"F d, Y")."</h5>
                                                    </div>
                                                    <div class='row' style='border-bottom:1px solid rgb(153, 146, 146);'>
                                                        <div class='col-4' style='font-size: 0.8rem'>".date_format($date,"g:i A")." - ".date_format($new_hour,"g:i A")."
                                                        </div>
                                                        <div class='col-1 d-flex align-items-center'>
                                                            <div
                                                                style='height: 10px; width:10px; border-radius:50%; background-color:".$event->color.";'>

                                                            </div>
                                                        </div>
                                                        <div class='col-7' style='font-size: 0.8rem'><button class='edit-event task-title' data-bs-toggle='modal' data-bs-target='#edit_event' value='".$event->id."'>".$event->title.".</button></div>
                                                    </div>
                                                </div>";
        }
        echo $main;

    }

    public function index()

    {
        $task = task::where('user', '=', session('LoggedIn'))->where('agencyId', '=', (session('agency')))->get();
        $recent = activityLog::where('agencyId', '=', session('agency'))->limit(5)->orderBy('id','Desc')->get();
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $today = date('Y-m-d H:i:s');
        $dateafterMonth = strtotime("+31days", strtotime($today));
        $dateafterMonth = date('Y-m-d H:i:s', $dateafterMonth);
        $leads = lead::where('status','!=','')->where('Addedby','=',session('LoggedIn'))->get();
        $visaEnquiry = visa::where('added','=',session('LoggedIn'))->where('stage','=','0')->get();
        $visaEnquiryToday = visa::where('added','=',session('LoggedIn'))->where('stage','=','0')->where('created_at','like', "%".date("Y-m-d")."%")->count();
        $visaApplied = visa::where('added','=',session('LoggedIn'))->where('stage','=','3')->get();
        $visaAppliedToday = visa::where('added','=',session('LoggedIn'))->where('stage','=','3')->where('appliedDate','like', "%".date("Y-m-d")."%")->count();

        $visaOpened = visa::where('added','=',session('LoggedIn'))->where('stage','=','4')->get();
        $visaGranted = visa::where('added','=',session('LoggedIn'))->where('stage','=','5')->get();
        $visaRejected = visa::where('added','=',session('LoggedIn'))->where('stage','=','6')->get();
        $category = category::where('agencyId','=',session('agency'));
        $newLead = lead::where('status','=','0')->get();
        $visa = visa::where('added','=',session('LoggedIn'))->get();
        $expire = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->whereBetween('visa.expiry', [$today, $dateafterMonth])->get();
         $i = "";
        foreach($category as $category){
           $lead = lead::where('category','=',$category->title)->get();
           $i.=$lead->count().",";
        }
        return view('index',['task'=>$task,'data'=> $i,'newLead'=>$newLead,'lead'=>$leads,'visaEnquiry'=>$visaEnquiry,'visaEnqiryToday'=>$visaEnquiryToday,'visaOpened'=>$visaOpened,'visaApplied'=>$visaApplied,'visaGranted'=>$visaGranted,'visaRejected'=>$visaRejected,'expire'=>$expire,'Agency'=>$Agency,'AuthUser'=>$AuthUser[0],'recent'=>$recent]);
    }
    public function load( Request $req){
        $activity = activityLog::where('agencyId','=',session('agency'))->where('id','<',$req->id)->orderBy('id','DESC')->limit(5)->get();
        return response()->json($activity);

    }
    public function addEvent(Request $req){
        $req->validate([
            'title'=>'required',
            'startDate'=>'required',
            'hour'=>'required|between:0,13',
            'color'=>'required',
            'assign'=>'required'
        ]);
        try{

            $event = new event();
            $event->agencyId = session('agency');
            $event->title = $req->title;
            $event->color = $req->color;
            $event->hour = $req->hour;
            $event->startDate = $req->startDate;
            $event->assignTo = $req->assign;
            $event->save();
            return back()->with('status','Event Added Successfully.');

        }catch(\Exception $e){
            return back()->with('status','Their is a problem while adding events.');
        }


    }
    public function editEvent($id){
        $event = event::find($id);
        if($event->count() > 0){
            if($event->agencyId == session('agency')){
                return response()->json($event);

            }
        }
    }
    public function updateEvent(Request $req){
        $req->validate([
            'id'=>'required|exists:events,id',
            'title'=>'required',
            'startDate'=>'required',
            'hour'=>'required|between:0,13',
            'color'=>'required',
            'assign'=>'required'
        ]);
        $event =  event::find($req->id);
        if($event->agencyId == session('agency')){

            try{

                $event->title = $req->title;
                $event->color = $req->color;
                $event->hour = $req->hour;
                $event->startDate = $req->startDate;
                $event->assignTo = $req->assign;
                $event->update();
                return back()->with('status','Event Updated Successfully.');

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while updating events.');
            }
        }else{
            return back();
        }
    }



}
