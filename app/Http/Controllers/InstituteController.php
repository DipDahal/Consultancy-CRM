<?php

namespace App\Http\Controllers;

use App\Models\Institute;
use App\Models\InstituteCources;
use App\Models\InstituteIntake;
use App\Models\InstitutesContactPeople;
use Illuminate\Http\Request;
use App\Models\instituteLocation;
use App\Models\agency;
use App\Models\User;
use App\Models\agent;
use App\Models\InstituteSuperAgent;
use App\Models\instituteDocument;
use Validator;

class InstituteController extends Controller
{
     public function add(){
        return redirect('/institutes')->with('add','test');
    }
    public function addAgent(Request $req){
        $req->validate([
            'InstituteId'=>'required|exists:institutes,id',
            'agent'=>'required|exists:agent,id'
        ]);
        $agent = agent::find($req->agent);
        $institute = Institute::find($req->InstituteId);
        if($agent->agencyId == session('agency') && $institute->agencyId == session('agency') ){
            $super = InstituteSuperAgent::where('agentId','=',$req->agent)->where('insId','=',$req->InstituteId)->where('agencyId','=',session('agency') )->count();
            if($super == 0){
                try{
                $superagent = new InstituteSuperAgent();
                $superagent->agencyId = session('agency');
                $superagent->added = session('LoggedIn');
                $superagent->insId = $req->InstituteId;
                $superagent->agentId = $req->agent;
                $superagent->save();
                return back()->with('status','Super Agent added successfully.');
            }catch(\Exception $e){
                return back()->with('status','Their is a problem while adding Super Agent.');

            }
        }else{
            return back()->with('status','Super Agent already added.');
        }

        }else{
            return back();
        }
    }
    public function deleteAgent($id){
        $check = InstituteSuperAgent::where('id','=',$id)->where('agencyId','=',session('agency'))->count();
        if($check > 0){
            try{
            $ins = InstituteSuperAgent::find($id);
            $ins->delete();
            return back()->with('status','Super Agent deleted successfully.');
        }catch(\Exception $e){
            return back()->with('status','Their is a problem while deleting Super Agent.');

        }

        }else{
            return back();
        }
    }
    function storeLocation(Request $req){
        $institute = Institute::find($req->id);
        $location = new instituteLocation();
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){

                try{
                    $location->instituteId = $req->id;
                    $location->agencyId = session('agency');
                $location->street = $req->street;
                $location->subrub = $req->subrub;
                $location->postcode = $req->postcode;
                $location->country = $req->country;
                $location->state = $req->state;
                $location->email = $req->email;
                $location->phone = $req->phone;
                $location->save();
                return back()->with('status','Location added successfully.');

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while adding location!');
            }
        }else{
            return back();
        }
        }else{
            return back();
        }
    }
    function updateLocation(Request $req){
        $location = instituteLocation::find($req->locationid);
        if($location->count() > 0 ){
            if($location->agencyId == session('agency')){


                try{
                $location->street = $req->street;
                $location->subrub = $req->subrub;
                $location->postcode = $req->postcode;
                $location->country = $req->country;
                $location->state = $req->state;
                $location->email = $req->email;
                $location->phone = $req->phone;
                $location->update();
                return back()->with('status','Location updated successfully.');

            }catch(\Exception $e){
                return back()->with('status','Their is a problem while updating location!');
            }
            }else{
                return back();
            }
        }else{
            return back();
        }
    }
    function deleteLocation($id){
        $location = instituteLocation::find($id);
        if($location->count() > 0){
            if($location->agencyId == session('agency')){
                try{

                    $location->delete();
            return back()->with('status','Location deleted successfully.');

                }catch(\Exception $e){
            return back()->with('status','Their is a problem while deleting location!');

                }
            }else{
                return back();
            }
        }else{
            return back();
        }
    }
    function editLocation($id){
        $location = instituteLocation::find($id);

        if($location->count() > 0){
            if($location->agencyId == session('agency')){
                return response()->json($location);

            }else{
                // return back();
            }

        }else{
            // return back();
        }
    }

    function storeData(Request $req)
    {
            $req->validate([
                'name'=>'required',
                'email'=>'required|email|unique:institutes,email',
                'phoneNumber'=>'required|numeric',
                'assessmentLevel'=>'required',
                'street'=>'required',
                'district'=>'required',
                'state'=>'required',
                'postCode'=>'required',
                'country'=>'required'
            ]);
        // try {
            $institute = new Institute();
            $institute->name = $req->name;
            $institute->shortName = $req->shortName;
            $institute->email = $req->email;
            $institute->website = $req->website;
            $institute->phoneNumber = $req->phoneNumber;
            $institute->invoiceTo = $req->invoiceTo;
            $institute->assessmentLevel = $req->assessmentLevel;
            $institute->addedBy = session('LoggedIn');
            $institute->agencyId = session('agency');
            $institute->save();
            $location = new instituteLocation();
            $location->agencyId = session('agency');
            $location->instituteId = $institute->id;
            $location->street = $req->street;
            $location->subrub = $req->district;
            $location->state = $req->state;
            $location->postcode = $req->postCode;
            $location->country = $req->country;
            $location->phone = $req->phoneNumber;
            $location->email = $req->email;
            $location->save();
            return back()->with('status', 'Institute Added Successfully.');
        // } catch (\Exception $e) {
        //     return back()->with('status', 'Their is a problem while adding Institute.');
        // }
    }
    public function fetchData($id)
    {
        $value = Institute::find($id);
        if($value->count() > 0){

            if($value->agencyId == session('agency')){

            return response()->json([
                'status' => 200,
                'instituteInfo' => $value,
            ]);
        }
    }
    }
    public function fetchDocument($id){
        $document = instituteDocument::where('instituteId','=',$id)->where('agencyId','=',session('agency'))->get();
        return response()->json($document);
    }
    public function upload(Request $req){
        $validator = Validator::make($req->all(), [
            'type' => 'required',

        ]);
        if ($validator->fails())
        {
            return response()->json(['status'=>'some error occured!','error'=>true]);
        }else{
            $institute = Institute::find($req->id);
            if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
                $fileName = time().str_replace('.'.$req->file->getClientOriginalExtension(),"",$req->file->getClientOriginalName()).$req->type.'-crm.'.$req->file->getClientOriginalExtension();
                $req->file->move(public_path('/instituteDocument'),$fileName);
                $document = new instituteDocument();
                $document->type = $req->type;
                $document->path = '/instituteDocument/'.$fileName;
                $document->instituteId = $req->id;
                $document->description = $req->description;
                $document->agencyId = session('agency');
                if($document->save()){
                    return response()->json(['status'=>'The file '.$req->file->getClientOriginalName().' has been uploaded.','error'=>false]);

                }else{
                    return response()->json(['status'=>'Their is a problem while uploading '.$req->file->getClientOriginalName().'!','error'=>true]);
                }
            }else{
                return response()->json(['status'=>'some error occured!','error'=>true]);
            }


        }
        }

    }
    public function update(Request $req){

        $req->validate([
            'id'=>'required|exists:institutes,id',
            'nameEdit'=>'required',
            'emailEdit'=>'required|email|unique:institutes,email,'.$req->id,
            'phoneNumberEdit'=>'required|numeric',
            'assessmentLevelEdit'=>'required',

        ]);
        $institute =Institute::find($req->id);
        if($institute->count() > 0){


        if($institute->agencyId == session('agency')){
    try {
        $institute->name = $req->nameEdit;
        $institute->shortName = $req->shortName;
        $institute->email = $req->emailEdit;
        $institute->website = $req->website;
        $institute->phoneNumber = $req->phoneNumberEdit;
        $institute->assessmentLevel = $req->assessmentLevelEdit;

        $institute->update();
        return back()->with('status', 'Institute Updated Successfully.');
    } catch (\Exception $e) {
        return back()->with('status', 'Their is a problem while updating Institute.');
    }}else{
        return back();
    }}else{
        return back();
    }
    }
    public function index()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $value = Institute::where('agencyId', '=', session('agency'))->get();
        return view('institute', ['institutes' => $value, 'AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }


    public function storeContactPerson(Request $req)
    {
        $institutecheck = Institute::find($req->id);
        if($institutecheck->count() > 0){
            if($institutecheck->agencyId == session('agency')){


                try {
                $institute =  new InstitutesContactPeople();
            $institute->instituteId = $req->id;
            $institute->name = $req->name;
            $institute->position = $req->position;
            $institute->phoneOne = $req->phoneOne;
            $institute->phoneTwo = $req->phoneTwo;
            $institute->email = $req->email;
            $institute->agencyId = session('agency');
            $institute->save();
            return back()->with('status', 'Contact Person Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Adding Contact Person!');
        }
    }else{
        return back();
    }
    }else{
        return back();
    }
    }
public function delete($id){
    $value = Institute::find($id);
    if($value->count() > 0){

        if($value->agencyId == session('agency')){
            try{
                $value->delete();
                return back()->with('status','Institute deleted successfully.');
            }catch(\Exception $e){
                return back()->with('status','Their is a problem while deleting Institute.');

            }
        }else{
            return back();
        }
    }else{
        return back();
    }
}
    public function storeCourses(Request $req)

    {
        $institutecheck = Institute::find($req->id);
        if($institutecheck->count() > 0){
            if($institutecheck->agencyId == session('agency')){
        try {
            $institute = new InstituteCources();
            $institute->instituteId = $req->id;
            $institute->courseName = $req->courseName;
            $institute->level = $req->level;
            $institute->tutionFee = $req->tutionFee;
            $institute->feeForCoe = $req->feeForCoe;
            $institute->commission = $req->commission;
            $institute->mergeCourse = $req->mergeCourse;
            $institute->agencyId = session('agency');
            $institute->save();
            return back()->withInput(['tab' => 'courses'])->with('status', 'Courses Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Adding Courses!');
        }
    }else{
            return back();
        }
    }else{
        return back();
    }
    }
    public function storeIntake(Request $req)
    {
        $institutecheck = Institute::find($req->id);
        if($institutecheck->count() > 0){
            if($institutecheck->agencyId == session('agency')){
        try {
            $institute = new InstituteIntake();
            $institute->institueId = $req->id;
            $institute->intakeDate = $req->intakeDate;
            $institute->description = $req->intakeDescription;
            $institute->mergeIntake = $req->intakeMerge;
            $institute->agencyId = session('agency');
            $institute->save();
            return back()->withInput(['tab' => 'intakes'])->with('status', 'Intake Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Adding Intake!');
        }}else{
            return back();
        }}else{
            return back();
        }
    }


    public function storeRequirements(Request $req)
    {
        $institutecheck = Institute::find($req->id);
        if($institutecheck->count() > 0){
            if($institutecheck->agencyId == session('agency')){
        try {
            $institute = Institute::find($req->id);
            $institute->turnAroundTime = $req->turnAroundTime;
            $institute->documentsRequirement = $req->documentsRequirement;
            $institute->minimumRequirement = $req->minimumRequirement;
            $institute->lodgementRequirement = $req->lodgementRequirement;
            $institute->commissionProcessing = $req->commissionRequirement;
            $institute->otherNotes = $req->otherNotes;
            $institute->agencyId = session('agency');
            $institute->update();
             return back()->withInput(['tab' => 'requirements'])->with('status', 'Requirement Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Updating Requirements!');
        }}else{
            return back();
        }}else{
            return back();
        }
    }
    public function generalInformation($id)
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $institute = Institute::find($id);
        if(!empty( $institute) ){
            if($institute->agencyId == session('agency')){
                $location = instituteLocation::where('instituteId','=',$id)->where('agencyId','=',session('agency'))->get();
                $contactperson = InstitutesContactPeople::where('instituteId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $courses = InstituteCources::where('instituteId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $Intake = InstituteIntake::where('institueId', '=', $id)->where('agencyId', '=', session('agency'))->get();
                $super = InstituteSuperAgent::select('institute_super_agent.*','agent.name')->join('agent','institute_super_agent.agentId','=','agent.id')->where('institute_super_agent.insId','=',$id)->where('institute_super_agent.agencyId','=',session('agency'))->get();
                return view('instituteDetails', [ 'super'=>$super,'institute' => $institute, 'contactPerson' => $contactperson, 'courses' => $courses, 'intake' => $Intake, 'AuthUser' => $AuthUser[0], 'Agency' => $Agency,'location'=>$location]);
            }else{
                return back();
            }
        }else{
            return back();
        }
    }
    public function editContact($id)
    {
        $contactperson = InstitutesContactPeople::find($id);
        if($contactperson->count() > 0){
            if($contactperson->agencyId == session('agency')){
        return response()->json([
            'status' => 200,
            'contact' => $contactperson
        ]);
    }}
    }
    public function updateContactPerson(Request $req)
    {
        $institute =   InstitutesContactPeople::find($req->id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
        try {
            $institute->name = $req->name;
            $institute->position = $req->position;
            $institute->phoneOne = $req->phoneOne;
            $institute->phoneTwo = $req->phoneTwo;
            $institute->email = $req->email;
            $institute->update();
            return back()->with('status', 'Contact Person updated Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while updating Contact Person!');
        }}else{
            return back();
        }}else{
            return back();
        }
    }
    public function deleteContactPerson($id)
    {
        $institute = InstitutesContactPeople::find($id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
        try {
            $institute->delete();
            return back()->with('status', 'Contact Person Deleted Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Deleting Contact Person!');
        }}else{
            return back();
        }}else{
            return back();
        }
    }
    public function editCourse($id)
    {
        $courses = InstituteCources::find($id);
        if($courses->count() > 0){
            if($courses->agencyId == session('agency')){
        return response()->json([
            'status' => 200,
            'course' => $courses
        ]);}}
    }
    public function updateCourse(Request $req)
    {
        $institute =  InstituteCources::find($req->id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
        try {
            $institute->courseName = $req->courseName;
            $institute->level = $req->level;
            $institute->tutionFee = $req->tutionFee;
            $institute->feeForCoe = $req->feeForCoe;
            $institute->commission = $req->commission;
            $institute->mergeCourse = $req->mergeCourse;
            $institute->save();
            return back()->withInput(['tab' => 'courses'])->with('status', 'Courses Updated Successfully.');
        } catch (\Exception $e) {
            return back()->withInput(['tab' => 'courses'])->with('status', 'Thier is a problem while Updating Courses!');
        }}else{
            return back();
        }
    }else{
        return back();
    }
    }
    public function deleteCourse($id)
    {
        $institute = InstituteCources::find($id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
        try {
            $institute->delete();
            return back()->withInput(['tab' => 'courses'])->with('status', 'Course Deleted Successfully.');
        } catch (\Exception $e) {
            return back()->withInput(['tab' => 'courses'])->with('status', 'Thier is a problem while Deleting Course!');
        }}else{
            return back();
        }
    }else{
        return back();
    }
    }
    public function editIntake($id)
    {
        $Intake = InstituteIntake::find($id);
        if($Intake->count() > 0){
            if($Intake->agencyId == session('agency')){
        return response()->json([
            'status' => 200,
            'intake' => $Intake
        ]);
    }
}
    }
    public function updateIntake(Request $req)
    { $institute = InstituteIntake::find($req->id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){
        try {

            $institute->intakeDate = $req->intakeDate;
            $institute->description = $req->intakeDescription;
            $institute->mergeIntake = $req->intakeMerge;
            $institute->save();
            return back()->withInput(['tab' => 'intakes'])->with('status', 'Intake Updated Successfully.');
        } catch (\Exception $e) {
            return back()->withInput(['tab' => 'intakes'])->with('status', 'Thier is a problem while Updating Intake!');
        }}else{
            return back();
        }}else{
            return back();
        }
    }
    public function deleteIntake($id)
    {
        $institute = InstituteIntake::find($id);
        if($institute->count() > 0){
            if($institute->agencyId == session('agency')){


                try {
                    $institute->delete();
                    return back()->withInput(['tab' => 'intakes'])->with('status', 'Intake Deleted Successfully.');
                } catch (\Exception $e) {
                    return back()->withInput(['tab' => 'intakes'])->with('status', 'Thier is a problem while Deleting Intake!');
                }
            }else{
                return back();
            }
        }else{
            return back();
        }
    }
    public function advanced(){
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        return view('institute-search', ['AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function advancedSearch(Request $req){
        $course = InstituteCources::query();
        $course->select('institute_cources.*','institutes.name','institute_location.subrub','institute_location.state','institute_location.postCode','institute_location.country','institutes.assessmentLevel','institutes.superAgent')->join('institutes','institute_cources.instituteId','=','institutes.id')->join('institute_location','institute_location.instituteId','=','institutes.id');
         if($req->institute != ""){
            $course->where('institute_cources.instituteId','=',$req->institute);
         }
         if($req->course != ""){
            $course->where('institute_cources.courseName','like','%'.$req->institute.'%');
         }
         if($req->tutionfrom !="" && $req->tutionto !=""){
            $course->whereBetween('institute_cources.tutionFee',[$req->tutionfrom,$req->tutionto]);
         }
         if($req->subrub != ""){
            $course->where('institute_location.subrub','like','%'.$req->subrub.'%');
         }
         if($req->state != ""){
            $course->where('institute_location.state','like','%'.$req->state.'%');
         }
         if($req->postcode != ""){
            $course->where('institute_location.postCode','like','%'.$req->postcode.'%');
         }
         if($req->country != ""){
            $course->where('institute_location.country','like','%'.$req->country.'%');
         }
         if($req->assessment != ""){
            $course->where('institutes.assessmentLevel','=',$req->assessment);
         }
         if($req->super != ""){
            if($req->super == "none"){

                $course->where('institutes.superAgent','=','');
            }else{

                $course->where('institutes.superAgent','=',$req->super);
            }
         }
         return response()->json([
            'status'=>200,
            'course'=> $course->where('institute_cources.agencyId','=',session('agency'))->get(),
         ]);


    }
}
