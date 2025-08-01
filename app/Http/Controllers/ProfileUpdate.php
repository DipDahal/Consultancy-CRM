<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\agency;
use App\Models\Bankinfo;
use App\Models\Emergency;
use App\Models\Personals;
use App\Models\Familyinfo;
use Illuminate\Http\Request;
use App\Models\Educationinfo;
use App\Models\Personal_info;
use App\Models\Experienceinfo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Facades\Image;

class ProfileUpdate extends Controller
{
    public function index()
    {
        $AuthUser = User::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $personal = Personals::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
        $personalInfo = Personal_info::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
        $emergency = Emergency::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
        $panno = Bankinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
        $additionalfamily = Familyinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->get();
        $profileEducation = Educationinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->get();
        $profileExperience = Experienceinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->get();
        return view('profile', [
            'profile' => $personal, 'profileInfo' => $personalInfo, 'emergency' => $emergency,
            'panno' => $panno, 'additionalfamily' => $additionalfamily,
            'profileEducation' => $profileEducation, 'profileExperience' => $profileExperience,'AuthUser'=>$AuthUser,'Agency'=>$Agency
        ]);

    }
    public function changePassword(Request $req){
        $req->validate([
            'oldPassword'=>'required',
            'newpassword'=>'required|confirmed|min:8|max:15',
        ]);
        $user = User::where('userName','=',session('LoggedIn'))->where('agencyId','=',session('agency'))->first();
        if (Hash::check($req->oldPassword, $user->password)) {
            try{

                $user->password = Hash::make($req->updatepassword);
                $user->update();
                return back()->with('status','Your password was changed successfully.');
            }catch(\Exception $e){
                return back()->with('status','Their is a problem while changing password.');

            }
        }else{
            return back()->withErrors(['oldPassword'=>"The old password doesn't match."]);
        }

    }
    public function storePersonalData(Request $req, $id)
    {
        try {
            $user = Personals::find($id);
            $user->dateOfJoin = $req->input('dateOfJoin');
            $user->DOB = $req->input('dateOfBirth');
            $user->reportsTo = $req->input('reportTo');
            $user->save();
            $user1 = User::find($id);
            $user1->sex = $req->input('sex');
            $user1->phoneNumber = $req->input('phoneNumber');
            $user1->email = $req->input('emailAddress');
            $user1->street = $req->input('street');
            $user1->district = $req->input('district');
            $user1->state = $req->input('state');
            $user1->postCode = $req->input('postCode');
            $user1->country = $req->input('country');
            $user1->save();
            return back()->with('status', 'Data Added Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileInfo(Request $req, $id)
    {
        try {
            $user = Personal_info::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
            $user->userName = $req->input('profileUsernameInfo');
            $user->passportNo = $req->input('profilePassportInfo');
            $user->passportExpire = $req->input('passportExpiry');
            $user->nationality = $req->input('nationality');
            $user->religion = $req->input('religion');
            $user->maritalStatus = $req->input('maritalStatus');
            $user->empOfSpouse = $req->input('occupation');
            $user->noOfChildren = $req->input('children');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfilePic(Request $req, $id)
    {
        try {
            $inv = DB::table('users')->max('id');
            $maxId = intval($inv);
            $userId = $maxId + 1;
            $user = User::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
            if (empty($req->file('avatar'))) {
                return back()->with('status', 'same Profile Loaded');
            } else {
                $originalImage = $req->file('avatar');
                $thumbnailImage = Image::make($originalImage);
                $thumbnailPath = public_path() . '/thumbnail/';
                $originalPath = public_path() . '/images/';
                $saveTime = time()+$userId;
                $thumbnailImage->save($originalPath . $saveTime . $originalImage->getClientOriginalName());
                $thumbnailImage->resize(150, 150);
                $thumbnailImage->save($thumbnailPath . $saveTime . $originalImage->getClientOriginalName());

                $user->avatar = $saveTime . $originalImage->getClientOriginalName();
            }
            $user->save();
            return back()->with('status', 'Image Uploaded Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Your Image format is invalid!! Try again']);
        }
    }
    public function storeProfileEmergency(Request $req, $id)
    {
        try {
            $user = Emergency::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
            $user->userName = $req->input('profileUsernameEmergencyP');
            $user->emergencyPrimaryName = $req->input('profileNameEmergencyP');
            $user->emergencyPrimaryRel = $req->input('profileRelationEmergencyP');
            $user->emergencyPrimaryPhone1 = $req->input('phoneNumberPrimary1');
            $user->emergencyPrimaryPhone2 = $req->input('phoneNumberPrimary2');
            $user->emergencySecName = $req->input('profileNameEmergencyS');
            $user->emergencySecRel = $req->input('profileRelationEmergencyS');
            $user->emergencySecPhone1 = $req->input('emergencyPhoneSec');
            $user->emergencySecPhone2 = $req->input('emergencyPhoneSec2');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileBank(Request $req, $id)
    {
        try {
            $user = Bankinfo::where('agencyId', '=', session('agency'))->where('userName', '=', session('LoggedIn'))->first();
            $user->userName = $req->input('profileUsernameBank');
            $user->bankName = $req->input('profileNameBank');
            $user->bankAcc = $req->input('accountNoBranch');
            $user->bankBranch = $req->input('branchBank');
            $user->bankPan = $req->input('PANNoBranch');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileFamily(Request $req)
    {
        try {
            $user = new Familyinfo();
            $saveId = session('agency');
            $user->agencyId = $saveId;
            $user->userName = $req->input('profileFamilyUsername');
            $user->familyName = $req->input('profilefamilyName');
            $user->familyRelation = $req->input('profileFamilyRelation');
            $user->familyDOB = $req->input('dateOfBirthFamily');
            $user->familyPhone = $req->input('phoneFamily');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileEducation(Request $req)
    {
        try {
            $user = new Educationinfo();
            $saveId = session('agency');
            $user->agencyId = $saveId;
            $user->userName = $req->input('profileEducation');
            $user->eduUnivName = $req->input('profileUniversity');
            $user->eduDegree = $req->input('profileEduDegree');
            $user->eduDegreeName = $req->input('profileEduStream');
            $user->eduYearFrom = $req->input('eduYearFrom');
            $user->eduYearTo = $req->input('eduYearTo');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
    public function storeProfileExperience(Request $req)
    {
        try {
            $user = new Experienceinfo();
            $saveId = session('agency');
            $user->agencyId = $saveId;
            $user->userName = $req->input('profileExperience');
            $user->expOrgName = $req->input('profileOrganization');
            $user->expOrgPosition = $req->input('profilePosition');
            $user->expJoinDate = $req->input('expYearFrom');
            $user->expFinishDate = $req->input('expYearTo');
            $user->save();
            return back()->with('status', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Some error Occur Please Try again']);
        }
    }
}
