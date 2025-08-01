<?php

namespace App\Http\Controllers;

// use Exception;
use App\Models\lead;
use App\Models\User;
use App\Models\visa;
use App\Models\agency;
use App\Models\branch;
use App\Models\visaTypes;
use Illuminate\Http\Request;
use App\Models\activityLog;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';



class visaController extends Controller
{
    public function index()
    {
        $recent = activityLog::where('tableType','=','1')->where('agencyId', '=', session('agency'))->limit(5)->orderBy('id','Desc')->get();
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $today = date('Y-m-d H:i:s');
        $dateafterMonth = strtotime("+31days", strtotime($today));
        $dateafterMonth = date('Y-m-d H:i:s', $dateafterMonth);
        $enquiry = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '0')->where('visa.agencyId', '=', session('agency'))->get();
        $drafted = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '1')->where('visa.agencyId', '=', session('agency'))->get();
        $ready = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '2')->where('visa.agencyId', '=', session('agency'))->get();
        $applied = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '3')->where('visa.agencyId', '=', session('agency'))->get();
        $opened = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '4')->where('visa.agencyId', '=', session('agency'))->get();
        $granted = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '5')->where('visa.agencyId', '=', session('agency'))->get();
        $rejected = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '6')->where('visa.agencyId', '=', session('agency'))->get();
        $withdrawn = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->where('visa.stage', '=', '7')->where('visa.agencyId', '=', session('agency'))->get();
        $expire = visa::select('visa.*', 'visatypes.class', 'visatypes.type', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber')->join('lead', 'visa.clientId', '=', 'lead.id')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->whereBetween('visa.expiry', [$today, $dateafterMonth])->where('visa.agencyId', '=', session('agency'))->get();

        return view('visa', ['enquiry' => $enquiry, 'drafted' => $drafted, 'ready' => $ready, 'applied' => $applied, 'opened' => $opened, 'granted' => $granted, 'rejected' => $rejected, 'withdrawn' => $withdrawn, 'expire' => $expire, 'AuthUser' => $AuthUser, 'Agency' => $Agency,'recent'=>$recent]);
    }
    public function load( Request $req){
        $activity = activityLog::where('tableType','=','1')->where('agencyId','=',session('agency'))->where('id','<',$req->id)->orderBy('id','DESC')->limit(5)->get();
        return response()->json($activity);

    }
    public function edit($id)
    {
        $visa = visa::find($id);
        if($visa->agencyId == session('agency')){

            return response()->json([
                'status' => 200,
                'visa' => $visa,
            ]);
        }
    }
    public function editmail($id){
        $visa = visa::select('visa.trn','visa.dependent','lead.firstName','lead.middleName','lead.lastName','lead.emailAddress','visatypes.type','visatypes.class','visatypes.ImmigrationFee','visatypes.serviceFee')->join('visatypes','visa.visaType','=','visatypes.id')->join('lead','visa.clientId','=','lead.id')->where('visa.id','=',$id)->first();
        // if($visa->agencyId == session('agency')){
        return response()->json([
            'status' => 200,
            'visa' => $visa,
        ]);
    // }

    }
    public function add(Request $req)
    {
        try {

            $visa = new visa();
            if ($req->destination != null) {
                $checklist = array_filter($req->destination);
                $checklist = implode(",", $checklist);
                $visa->checklist = $checklist;
            }
            $visa->clientId = $req->clientId;
            $visa->visaType = $req->visaType;
            $visa->immigrationFee = $req->immigrationFee;
            $visa->serviceCharge = $req->serviceCharge;
            $visa->trn = $req->TRN;
            $visa->assignUser = $req->assignUser;
            if ($req->dependent == 'yes') {
                $visa->dependent = $req->dependentnumber;
            }

            $visa->Notes = $req->notes;
            $visa->stage = 0;
            $visa->added = session('LoggedIn');
            $visa->agencyId = session('agency');
            $visa->save();
            if(!empty($req->notify)){
                $lead = lead::find($req->clientId);
                $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
                $mail = new PHPMailer();
                // set mailer to use smtp
                $mail->isMail();
                // define smtp host
                $mail->Host = "smtp.titan.email";
                // enable smtp authentication
                $mail->SMTPAuth = "true";
                // set type of encryption
                $mail->SMTPSecure = "ssl";
                // set port of smtp
                $mail->Port = "465";
                // set gmail username
                $mail->Username = "info@encsfood.com";
                // set gmail password
                $mail->Password = "Nungsidip@9862";
                // set email subject
                $mail->Subject = "Visa Application Added.";
                // set sender email
                $mail->setFrom("info@encsfood.com");
                // set body
                $mail->isHTML(true);
                $mail->Body = $req->message.$user->signature;
                // set address
                $mail->addAddress($lead->emailAddress);
               if($mail->Send()){
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = session('LoggedIn').'sent an email to '.$lead->firstName.' '.$lead->middleName.' '.$lead->lastName;
                $activity->Description = $req->message.$user->signature;
                $activity->tableType = '1';
                $activity->logType = '4';
                $activity->logsId = $req->id;
                $activity->save();
               }
            }
            $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa application created by '.$req->assignUser;
                $activity->Description = 'Visa application created';
                $activity->tableType = '1';
                $activity->logType = '3';
                $activity->logsId = $visa->id;
                $activity->save();
            return back()->with('status', 'Visa Added Successfully');
        } catch (\Exception $e) {

            return back()->with('status', 'Their is a problem while Adding Visa.');
        }
    }
    public function assignuser(Request $req)
    {
        // $req->validate([
        //     'assignUser' => 'required|exists:users,userName',
        //     'id'=> 'required|exists:visa,id'
        // ]);
        $visa = visa::find($req->id);
        if ($visa->agencyId == session('agency')) {

            try {
                $visa->assignUser = $req->assignUser;
                $visa->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa application assigned to '.$req->assignUser;
                $activity->Description =    'A visa application has been assigned to '.$req->assignUser.' by '.session('LoggedIn').'.<br>
                <b>Assigned Date:</b>'.date('Y/m/d');
                $activity->tableType = '1';
                $activity->logType = '2';
                $activity->logsId = $req->id;
                $activity->save();
                return back()->with('status', 'User assigned successfully.');

            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while assining user!');
            }
        } else {
            return back();
        }
    }
    public function withdraw($id)
    {
        $visa = visa::find($id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 7;
                $visa->Notes = "Visa Application Withdrawn";
                $visa->grantedDate = date("Y-m-d");
                $visa->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description = 'Visa application withdrawn';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully withdrawn.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while  visa withdrawn.');
            }
        } else {
            return back();
        }
    }
    public function drafted($id)
    {
        $visa = visa::find($id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 1;
                $visa->update();
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to Drafted.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully converted to Drafted.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting visa to Drafted.');
            }
        } else {
            return back();
        }
    }
    public function ready($id)
    {
        $visa = visa::find($id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 2;
                $visa->update();

                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to Drafted.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully Converted to ready to apply.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting to ready to apply.');
            }
        } else {
            return back();
        }
    }
    public function applied(Request $req)
    {
        $visa = visa::find($req->id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 3;
                $visa->trn = $req->trn;
                $visa->appliedDate = date('Y-m-d');
                $visa->update();
                if(!empty($req->notify)){
                    $lead = lead::find($visa->clientId);
                    $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
                    $mail = new PHPMailer();
                    // set mailer to use smtp
                    $mail->isMail();
                    // define smtp host
                    $mail->Host = "smtp.titan.email";
                    // enable smtp authentication
                    $mail->SMTPAuth = "true";
                    // set type of encryption
                    $mail->SMTPSecure = "ssl";
                    // set port of smtp
                    $mail->Port = "465";
                    // set gmail username
                    $mail->Username = "info@encsfood.com";
                    // set gmail password
                    $mail->Password = "Nungsidip@9862";
                    // set email subject
                    $mail->Subject = "Visa Application Applied.";
                    // set sender email
                    $mail->setFrom("info@encsfood.com");
                    // set body
                    $mail->isHTML(true);
                    $mail->Body = $req->messageapplied.$user->signature;
                    // set address
                    $mail->addAddress($lead->emailAddress);
                   if($mail->Send()){
                    $activity = new activityLog();
                    $activity->agencyId = session('agency');
                    $activity->clientId = $visa->clientId;
                    $activity->subject = session('LoggedIn').'sent an email to'.$lead->firstName.' '.$lead->middleName.' '.$lead->lastName;
                    $activity->Description = $req->messageapplied.$user->signature;
                    $activity->tableType = '1';
                    $activity->logType = '4';
                    $activity->logsId = $req->id;
                    $activity->save();
                   }

                }
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to Applied.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $req->id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully Converted to Applied.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting to Applied.');
            }
        } else {
            return back();
        }
    }
    public function opened(Request $req)
    {
        $visa = visa::find($req->id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 4;
                $visa->trn = $req->trn;
                $visa->openedDate = date('Y-m-d');
                $visa->update();
                if(!empty($req->notify)){
                    $lead = lead::find($visa->clientId);
                    $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
                    $mail = new PHPMailer();
                    // set mailer to use smtp
                    $mail->isMail();
                    // define smtp host
                    $mail->Host = "smtp.titan.email";
                    // enable smtp authentication
                    $mail->SMTPAuth = "true";
                    // set type of encryption
                    $mail->SMTPSecure = "ssl";
                    // set port of smtp
                    $mail->Port = "465";
                    // set gmail username
                    $mail->Username = "info@encsfood.com";
                    // set gmail password
                    $mail->Password = "Nungsidip@9862";
                    // set email subject
                    $mail->Subject = "Visa Application Opened.";
                    // set sender email
                    $mail->setFrom("info@encsfood.com");
                    // set body
                    $mail->isHTML(true);
                    $mail->Body = $req->messageapplied.$user->signature;
                    // set address
                    $mail->addAddress($lead->emailAddress);
                   if($mail->Send()){
                    $activity = new activityLog();
                    $activity->agencyId = session('agency');
                    $activity->clientId = $visa->clientId;
                    $activity->subject = session('LoggedIn').'sent an email to'.$lead->firstName.' '.$lead->middleName.' '.$lead->lastName;
                    $activity->Description = $req->messageapplied.$user->signature;
                    $activity->tableType = '1';
                    $activity->logType = '4';
                    $activity->logsId = $req->id;
                    $activity->save();
                   }
                }
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to case opened.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $req->id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully Converted to Case Opened.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting to Case Opened.');
            }
        } else {
            return back();
        }
    }
    public function granted(Request $req)
    {
        $visa = visa::find($req->id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 5;
                $visa->trn = $req->trn;
                $visa->expiry = $req->expiry;
                $visa->grantedDate = date('Y-m-d');

                $visa->update();
                if(!empty($req->notify)){
                    $lead = lead::find($visa->clientId);
                    $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
                    $mail = new PHPMailer();
                    // set mailer to use smtp
                    $mail->isMail();
                    // define smtp host
                    $mail->Host = "smtp.titan.email";
                    // enable smtp authentication
                    $mail->SMTPAuth = "true";
                    // set type of encryption
                    $mail->SMTPSecure = "ssl";
                    // set port of smtp
                    $mail->Port = "465";
                    // set gmail username
                    $mail->Username = "info@encsfood.com";
                    // set gmail password
                    $mail->Password = "Nungsidip@9862";
                    // set email subject
                    $mail->Subject = "Visa Application granted.";
                    // set sender email
                    $mail->setFrom("info@encsfood.com");
                    // set body
                    $mail->isHTML(true);
                    $mail->Body = $req->messagegranted.$user->signature;
                    // set address
                    $mail->addAddress($lead->emailAddress);
                   if($mail->Send()){
                    $activity = new activityLog();
                    $activity->agencyId = session('agency');
                    $activity->clientId = $visa->clientId;
                    $activity->subject = session('LoggedIn').'sent an email to'.$lead->firstName.' '.$lead->middleName.' '.$lead->lastName;
                    $activity->Description = $req->messagegranted.$user->signature;
                    $activity->tableType = '1';
                    $activity->logType = '4';
                    $activity->logsId = $req->id;
                    $activity->save();
                   }
                }
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to granted.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $req->id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully Converted to Granted.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting to Granted.');
            }
        } else {
            return back();
        }
    }
    public function rejected(Request $req)
    {
        $visa = visa::find($req->id);
        if ($visa->agencyId == session('agency')) {
            try {
                $visa->stage = 6;
                $visa->update();
                if(!empty($req->notify)){
                    $lead = lead::find($visa->clientId);
                    $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
                    $mail = new PHPMailer();
                    // set mailer to use smtp
                    $mail->isMail();
                    // define smtp host
                    $mail->Host = "smtp.titan.email";
                    // enable smtp authentication
                    $mail->SMTPAuth = "true";
                    // set type of encryption
                    $mail->SMTPSecure = "ssl";
                    // set port of smtp
                    $mail->Port = "465";
                    // set gmail username
                    $mail->Username = "info@encsfood.com";
                    // set gmail password
                    $mail->Password = "Nungsidip@9862";
                    // set email subject
                    $mail->Subject = "Visa Application rejected.";
                    // set sender email
                    $mail->setFrom("info@encsfood.com");
                    // set body
                    $mail->isHTML(true);
                    $mail->Body = $req->messageapplied.$user->signature;
                    // set address
                    $mail->addAddress($lead->emailAddress);
                   if($mail->Send()){
                    $activity = new activityLog();
                    $activity->agencyId = session('agency');
                    $activity->clientId = $visa->clientId;
                    $activity->subject = session('LoggedIn').'sent an email to'.$lead->firstName.' '.$lead->middleName.' '.$lead->lastName;
                    $activity->Description = $req->messageapplied.$user->signature;
                    $activity->tableType = '1';
                    $activity->logType = '4';
                    $activity->logsId = $req->id;
                    $activity->save();
                   }
                }
                $activity = new activityLog();
                $activity->agencyId = session('agency');
                $activity->clientId = $visa->clientId;
                $activity->subject = 'Visa status changed by '.session('LoggedIn');
                $activity->Description =    'Visa application status changed to Rejected.';
                $activity->tableType = '1';
                $activity->logType = '1';
                $activity->logsId = $req->id;
                $activity->save();
                return back()->with('status', 'Visa Application successfully Converted to Rejected.');
            } catch (Exception $e) {
                return back()->with('status', 'Their is a problem while converting to Rejected.');
            }
        } else {
            return back();
        }
    }
    public function advanced(Request $req)
    {
        $visa = visa::query();
        if (array_search('assigned', $req->checkbox) != "") {
            if ($req->assigned != "") {
                $visa->where('assignUser', '=', $req->assigned);
            }
        }
        if (array_search('branch', $req->checkbox) != "") {
            if ($req->branch != "") {
                $visa->select('visa.*', 'lead.branch')->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $req->branch);
            }
        }
        if (array_search('visaType', $req->checkbox) != "") {
            if ($req->visatype != "") {
                $visa->where('visaType', '=', $req->visatype);
            }
        }
        if (array_search('service', $req->checkbox) != "") {
            if ($req->visaFrom != "" && $req->visaTo) {
                $visa->whereBetween('serviceCharge', [$req->visaFrom, $req->visaTo]);
            }
        }
        if (array_search('expiry', $req->checkbox) != "") {
            if ($req->expiry != "") {
                $datevisa = explode('-', $req->expiry);
                $fromvisa = $datevisa[0];
                $tovisa = $datevisa[1];
                $visa->whereBetweem('expiry', [$fromvisa, $tovisa]);
            }
        }
        if (array_search('client', $req->checkbox) != "") {
            if ($req->client != "") {
                $visa->where('clientId', '=', $req->client);
            }
        }
        if (array_search('added', $req->checkbox) != "") {
            if ($req->added != "") {
                $visa->where('added', '=', $req->added);
            }
        }
        if (array_search('stage', $req->checkbox) != "") {
            if ($req->stage != "") {
                $visa->where('stage', '=', $req->stage);
            }
        }
        return response()->json([
            'status' => 200,
            'visa' => $visa->select('visa.*', 'lead.branch', 'lead.firstName', 'lead.middleName', 'lead.lastName', 'lead.emailAddress', 'lead.phoneNumber', 'visatypes.class', 'visatypes.type')->join('visatypes', 'visa.visaType', '=', 'visatypes.id')->join('lead', 'visa.clientId', '=', 'lead.id')->where('visa.agencyId', '=', session('agency'))->get(),
        ]);
    }
    public function report($type, $range)
    {
        $range = explode(",", $range);
        $from = explode('-', $range[0]);
        $from = $from[2] . "-" . $from[0] . "-" . $from[1];
        $to = explode('-', $range[1]);
        $to = $to[2] . "-" . $to[0] . "-" . $to[1];
        if ($type == 'branch') {
            $branch = branch::where('agencyId', '=', session('agency'))->get();
            $branchDetails = array();
            for ($i = 0; count($branch) > $i; $i++) {
                $visa = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('visa.agencyId', '=', session('agency'))->get();
                $visa = $visa->count();
                $visaEnquiry = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','0')->where('visa.agencyId', '=', session('agency'))->get();
                $visaEnquiry = $visaEnquiry->count();
                $visaDrafted = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','1')->where('visa.agencyId', '=', session('agency'))->get();
                $visaDrafted = $visaDrafted->count();
                $visaApply = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','2')->where('visa.agencyId', '=', session('agency'))->get();
                $visaApply = $visaApply->count();
                $visaApplied = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','3')->where('visa.agencyId', '=', session('agency'))->get();
                $visaApplied = $visaApplied->count();
                $visaOpened = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','4')->where('visa.agencyId', '=', session('agency'))->get();
                $visaOpened = $visaOpened->count();
                $visaGranted = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','5')->where('visa.agencyId', '=', session('agency'))->get();
                $visaGranted = $visaGranted->count();
                $visaRejected = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','6')->where('visa.agencyId', '=', session('agency'))->get();
                $visaRejected = $visaRejected->count();
                $visaWithdrawn = visa::whereBetween('visa.created_at', [$from, $to])->join('lead', 'visa.clientId', '=', 'lead.id')->where('lead.branch', '=', $branch[$i]->name)->where('stage','=','7')->where('visa.agencyId', '=', session('agency'))->get();
                $visaWithdrawn = $visaWithdrawn->count();

                $branchDetails = array_merge($branchDetails, [$i => ['id' => $branch[$i]->id, 'name' => $branch[$i]->name, 'added' => $visa, 'enquiry' => $visaEnquiry, 'drafted' => $visaDrafted, 'apply' => $visaApply, 'applied' => $visaApplied,'opened'=>$visaOpened,'granted'=>$visaGranted,'rejected'=>$visaRejected,'withdrawn'=>$visaWithdrawn]]);
            }

            return response()->json([
                'type' => 'branch',
                'branch' => $branchDetails
            ]);
        } elseif ($type == 'visaType') {
            $visaType = visaTypes::where('agencyId','=',session('agency'))->get();
            $visaTypeDetails = array();
            for ($i = 0; count($visaType) > $i; $i++) {
                $visa = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('agencyId', '=', session('agency'))->get();
                $visa = $visa->count();
                $visaEnquiry = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','0')->where('agencyId', '=', session('agency'))->get();
                $visaEnquiry= $visaEnquiry->count();
                $visaDrafted = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','1')->where('agencyId', '=', session('agency'))->get();
                $visaDrafted = $visaDrafted->count();
                $visaApply = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','2')->where('agencyId', '=', session('agency'))->get();
                $visaApply = $visaApply->count();
                $visaApplied = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','3')->where('agencyId', '=', session('agency'))->get();
                $visaApplied = $visaApplied->count();
                $visaOpened = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','4')->where('agencyId', '=', session('agency'))->get();
                $visaOpened = $visaOpened->count();
                $visaGranted = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','5')->where('agencyId', '=', session('agency'))->get();
                $visaGranted = $visaGranted->count();
                $visaRejected = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','6')->where('agencyId', '=', session('agency'))->get();
                $visaRejected = $visaRejected->count();
                $visaWithdrawn = visa::whereBetween('created_at', [$from, $to])->where('visaType', '=', $visaType[$i]->id)->where('stage','=','7')->where('agencyId', '=', session('agency'))->get();
                $visaWithdrawn = $visaWithdrawn->count();
                $visaTypeDetails = array_merge($visaTypeDetails, [$i => ['id' => $visaType[$i]->id, 'name' => $visaType[$i]->type.'('.$visaType[$i]->class.')', 'added' => $visa, 'enquiry' => $visaEnquiry, 'drafted' => $visaDrafted, 'apply' => $visaApply, 'applied' => $visaApplied,'opened'=>$visaOpened,'granted'=>$visaGranted,'rejected'=>$visaRejected,'withdrawn'=>$visaWithdrawn]]);
            }
            return response()->json([
                'type' => 'visaType',
                'visatype' => $visaTypeDetails,

            ]);
        } elseif ($type == 'Assignuser') {
            $assignedTo = User::where('agencyId','=',session('agency'))->get();
            $assignedToDetails = array();
            for ($i = 0; count($assignedTo) > $i; $i++) {
                $visa = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('visa.agencyId', '=', session('agency'))->get();
                $visa = $visa->count();
                $visaEnquiry = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','0')->where('agencyId', '=', session('agency'))->get();
                $visaEnquiry = $visaEnquiry->count();
                $visaDrafted = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','1')->where('agencyId', '=', session('agency'))->get();
                $visaDrafted = $visaDrafted->count();
                $visaApply = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','2')->where('agencyId', '=', session('agency'))->get();
                $visaApply = $visaApply->count();
                $visaApplied = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','3')->where('agencyId', '=', session('agency'))->get();
                $visaApplied = $visaApplied->count();
                $visaOpened = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','4')->where('agencyId', '=', session('agency'))->get();
                $visaOpened = $visaOpened->count();
                $visaGranted = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','5')->where('agencyId', '=', session('agency'))->get();
                $visaGranted = $visaGranted->count();
                $visaRejected = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','6')->where('agencyId', '=', session('agency'))->get();
                $visaRejected = $visaRejected->count();
                $visaWithdrawn = visa::whereBetween('created_at', [$from, $to])->where('assignUser', '=', $assignedTo[$i]->userName)->where('stage','=','7')->where('agencyId', '=', session('agency'))->get();
                $visaWithdrawn = $visaWithdrawn->count();
                $assignedToDetails = array_merge($assignedToDetails, [$i => ['id' => $assignedTo[$i]->id, 'name' => $assignedTo[$i]->userName, 'added' => $visa, 'enquiry' => $visaEnquiry, 'drafted' => $visaDrafted, 'apply' => $visaApply, 'applied' => $visaApplied,'opened'=>$visaOpened,'granted'=>$visaGranted,'rejected'=>$visaRejected,'withdrawn'=>$visaWithdrawn]]);
            }
            return response()->json([
                'type' => 'assignedTo',
                'assignedTo' => $assignedToDetails
            ]);
        } elseif ($type == 'Addedby') {
            $Addedby = User::where('agencyId','=',session('agency'))->get();
            $AddedbyDetails = array();
            for ($i = 0; count($Addedby) > $i; $i++) {
                $visa = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('visa.agencyId', '=', session('agency'))->get();
                $visa = $visa->count();
                $visaEnquiry = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','0')->where('agencyId', '=', session('agency'))->get();
                $visaEnquiry = $visaEnquiry->count();
                $visaDrafted = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','1')->where('agencyId', '=', session('agency'))->get();
                $visaDrafted = $visaDrafted->count();
                $visaApply = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','2')->where('agencyId', '=', session('agency'))->get();
                $visaApply = $visaApply->count();
                $visaApplied = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','3')->where('agencyId', '=', session('agency'))->get();
                $visaApplied = $visaApplied->count();
                $visaOpened = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','4')->where('agencyId', '=', session('agency'))->get();
                $visaOpened = $visaOpened->count();
                $visaGranted = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','5')->where('agencyId', '=', session('agency'))->get();
                $visaGranted = $visaGranted->count();
                $visaRejected = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','6')->where('agencyId', '=', session('agency'))->get();
                $visaRejected = $visaRejected->count();
                $visaWithdrawn = visa::whereBetween('created_at', [$from, $to])->where('added', '=', $Addedby[$i]->userName)->where('stage','=','7')->where('agencyId', '=', session('agency'))->get();
                $visaWithdrawn = $visaWithdrawn->count();
                $AddedbyDetails = array_merge($AddedbyDetails, [$i => ['id' => $Addedby[$i]->id, 'name' => $Addedby[$i]->userName, 'added' => $visa, 'enquiry' => $visaEnquiry, 'drafted' => $visaDrafted, 'apply' => $visaApply, 'applied' => $visaApplied,'opened'=>$visaOpened,'granted'=>$visaGranted,'rejected'=>$visaRejected,'withdrawn'=>$visaWithdrawn]]);
            }
            return response()->json([
                'type' => 'Addedby',
                'Addedby' => $AddedbyDetails
            ]);
        }


    }
    public function reportStatus($range,$branch,$added,$stage,$visatype,$assigned){
        $range = explode(",", $range);
        $from = explode('-', $range[0]);
        $from = $from[2] . "-" . $from[0] . "-" . $from[1];
        $to = explode('-', $range[1]);
        $to = $to[2] . "-" . $to[0] . "-" . $to[1];

        $visa = visa::query();

        if ($branch != 'all') {
            $visa->join('lead','visa.clientId','=','lead.id')->where('lead.branch', '=', $branch);
        }

        if ($added != 'all') {
            $visa->where('added', '=', $added);
        }
        if ($stage != 'all') {
            $visa->where('stage', '=', $stage);
        }
        if ($visatype != 'all') {
            $visa->where('visaType', '=', $visatype);
        }
        if ($assigned != 'all') {
            $visa->where('assignUser', '=', $assigned);
        }
        $response = $visa->select('visa.*','lead.firstName','lead.middleName','lead.lastName','lead.emailAddress','lead.phoneNumber','lead.branch','visatypes.type','visatypes.class','visatypes.serviceFee')->whereBetween('visa.created_at', [$from, $to])->join('lead','visa.clientId','=','lead.id')->join('visatypes','visa.visaType','=','visatypes.id')->where('visa.agencyId','=',session('agency'))->get();
        return response()->json([
            'status'=>200,
            'visa'=>$response

        ]);
    }
    public function AddVisa(){
        return redirect('/visa')->with('show','Add');
    }
    public function Tracker(){
        return redirect('/visa')->with('show','Tracker');
    }
    public function visaReport(){
        return redirect('/visa')->with('show','Report');
    }
    public function visaAdvanceSearch(){
        return redirect('/visa')->with('show','Advanced');
    }
}
