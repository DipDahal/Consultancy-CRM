<?php

namespace App\Http\Controllers;


use App\Models\lead;
use Illuminate\Http\Request;
use App\Models\agency;
use App\Models\User;
use App\Models\activityLog;
use App\Models\Bankinfo;
use App\Models\Educationinfo;
use App\Models\Emergency;
use App\Models\Experienceinfo;
use App\Models\Familyinfo;
use App\Models\Personals;
use App\Models\Personal_info;
use DB;

class ContactsController extends Controller
{
    //
    public function index()
    {

        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $contacts = lead::where('agencyId','=',session('agency'))->get();
        return view('contacts', ['contacts' => $contacts,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function addData(Request $req)
    {

        // try {
            $lead = new lead();
            $user = User::where('agencyId','=',session('agency'))->count();
            $user = $user + 1;
            $lead->leadId = $user;
            $lead->userName = session('LoggedIn');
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
            $lead->Addedby =  session('LoggedIn');
            $lead->assignedTo = "";
            $lead->Note = "";
            $lead->active = 0;
            $lead->agencyId = session('agency');
            $lead->save();
            $saveId = $lead->id;
            $user2 = new Personal_info();
            $user2->agencyId = session('agency');
            $user2->userName = session('LoggedIn');
            $user2->clientId = $saveId;
            $user2->save();
            $user3 = new Bankinfo();
            $user3->agencyId = session('agency');
            $user3->userName = session('LoggedIn');
            $user3->clientId = $saveId;
            $user3->save();
            $user7 = new Emergency();
            $user7->agencyId = session('agency');
            $user7->userName = session('LoggedIn');
            $user7->clientId = $saveId;
            $user7->save();
            $user8 = new Personals();
            $user8->agencyId = session('agency');
            $user8->userName = session('LoggedIn');
            $user8->clientId = $saveId;
            $user8->save();
            $activity = new activityLog();
            $activity->agencyId = session('agency');
            $activity->clientId = $lead->id;
            $activity->subject = 'Client added by '.session('LoggedIn');
            $activity->Description = 'Client added.';
            $activity->tableType = '2';
            $activity->logType = '3';
            $activity->logsId = $lead->id;
            $activity->save();
            return back()->with('status', 'Contacts Added Successfully.');
        // } catch (\Exception $e) {
        //     return back()->with('status', 'Their is a problem while adding Contacts!');
        // }
    }

    public function contactsearch(){
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        return view('contacts-search',['AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }

    public function Add(){
        return redirect('contacts')->with('show','Add');
    }
    public function importModal(){
        return redirect('contacts')->with('show','Import');
    }
      public function search($name){
        $client = lead::where(DB::raw('concat(firstName," ",lastName)'),'like','%'.$name.'%')->get();
        $result = '<ul class="bg-white" style="list-style: none; ">';

        foreach($client as $client){

            $result .=  '<li style="padding-top: 10px;padding-bottom:10px;"> <a href="/clientView/'.$client->id.'" style="color: #000;">'.$client->firstName." ".$client->middleName." ".$client->lastName.'('.$client->phoneNumber.')</a></li>';
            // $result = array_merge($result,["<a href='".$client->id."'>".$client->firstName." ".$client->middleName." ".$client->lastName."(".$client->phoneNumber.")</a>"]);
        }
        if($client->count() == 0){
            $result .= '<li style="padding-top: 10px;padding-bottom:10px;">No results found.</li></ul>';
        }else{

            $result = $result."</ul>";
        }
        echo $result;

    }
}
