<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\agency;
use Intervention\Image\Facades\Image;
use Stripe;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportUser;
use App\Imports\ImportUser;
use Exception;
use App\Models\Bankinfo;
use App\Models\Emergency;
use App\Models\Familyinfo;
use App\Models\Personal_info;
use App\Models\Personals;
class UserController extends Controller
{
    public function index(){
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        if(strtoupper( $AuthUser->userType) == "BRANCH ADMIN"){
        $users = User::where('agencyId','=',session('agency'))->get();
        return view('users', ['users' => $users,'AuthUser'=>$AuthUser,'Agency'=>$Agency]);
        }
        else{
            return back();
        }


    }
    public function DeleteUser($id){
         $user = User::find($id);
        if($user->agencyId == session('agency') ){
        try{

        $user->delete();
        return back()->with('status','Users Deleted Successfully.');
        }
        catch(\Exception $e){
            return back()->with('status','Their is a problem while Deleting Users!');
        }
    }else{
        return back();
    }
    }
    public function addUserData(Request $req){
        $users = User::where('agencyId','=',session('agency'))->count();
        $users = $users+1;

         $req->validate([
            'userName'=>'required|unique:users,userName',
            'email'=>'email|required|unique:users,email',
            'password'=>'required|min:8',
            'firstName'=>'required',
            'lastName'=>'required',
            'replyEmail'=>'email|required',
            'primaryBranch'=>'required',
            'sex'=>'required',
            'userType'=>'required',
            'phoneNumber'=>'required|numeric',

        ]);

        try {
        $user = new User();
        $user->firstName = $req->firstName;
        $user->middleName = $req->middleName;
        $user->lastName = $req->lastName;
        $user->userName = $req->userName;
        $user->password = Hash::make($req->password);
        $user->email = $req->email;
        $user->userid = $users;
        $user->sex = $req->sex;
        $user->userType = $req->userType;
        $user->street = $req->street;
        $user->district = $req->subrub;
        $user->state = $req->state;
        $user->postCode = $req->postCode;
        $user->country = $req->country;
        $user->phoneNumber = $req->phoneNumber;
        $user->agencyId = session('agency');
        $user->replyEmail = $req->replyEmail;
        $user->primaryBranch = $req->primaryBranch;
        $user->secondaryBranch = $req->secondaryBranch;
        if (empty($req->file('avatar'))) {

            $user->avatar = 'default.jpg';
        } else {
            $originalImage = $req->file('avatar');
            $thumbnailImage = Image::make($originalImage);
            $thumbnailPath = public_path() . '/thumbnail/';
            $originalPath = public_path() . '/images/';
            $thumbnailImage->save($originalPath . time() . $originalImage->getClientOriginalName());
            $thumbnailImage->resize(150, 150);
            $thumbnailImage->save($thumbnailPath . time() . $originalImage->getClientOriginalName());

            $user->avatar = time() . $originalImage->getClientOriginalName();
        }
        $user->save();
        $user1 = new Personals();
        $user1->userName = $req->userName;
        $user1->agencyId = session('agency');
        $user1->save();
        $user2 = new Personal_info();
        $user2->userName =  $req->userName;
        $user2->agencyId = session('agency');
        $user2->save();
        $user3 = new Emergency;
        $user3->userName =  $req->userName;
        $user3->agencyId = session('agency');
        $user3->save();
        $user4 = new Bankinfo;
        $user4->userName =  $req->userName;
        $user4->agencyId = session('agency');
        $user4->save();
        $user5 = new Familyinfo;
        $user5->userName =  $req->userName;
        $user5->agencyId = session('agency');
        $user5->save();
        return back()->with('status', 'User added successfully.');
        } catch (\Throwable $th) {
            return back()->with('status', 'Their is a problem while adding users!');
        }

    }
    public function edit($id){

        $user = User::find($id);
        if($user->agencyId == session('agency') ){
        return response()->json([
            'status'=>200,
            'user'=>$user,
        ]);
    }else{
        return back();
    }
    }
    public function update(Request $req){

        $req->validate([
            'emailEdit'=>'email|required|unique:users,email,'.$req->id,
            'firstNameEdit'=>'required',
            'lastNameEdit'=>'required',
            'replyEmailEdit'=>'email|required',
            'primaryBranchEdit'=>'required',
            'sexEdit'=>'required',
            'userTypeEdit'=>'required',
            'phoneNumberEdit'=>'required|numeric',
            'id'=>'required|exists:users,id',

        ]);
        $user = User::find($req->id);
        if($user->agencyId == session('agency') ){
        try {

        $user->firstName = $req->firstNameEdit;
        $user->middleName = $req->middleName;
        $user->lastName = $req->lastNameEdit;
        $user->email = $req->emailEdit;
        $user->sex = $req->sexEdit;
        $user->userType = $req->userTypeEdit;
        $user->street = $req->street;
        $user->district = $req->subrub;
        $user->state = $req->state;
        $user->postCode = $req->postCode;
        $user->country = $req->country;
        $user->phoneNumber = $req->phoneNumberEdit;
        $user->replyEmail = $req->replyEmailEdit;
        $user->primaryBranch = $req->primaryBranchEdit;
        $user->secondaryBranch = $req->secondaryBranch;

        $user->update();
        return back()->with('status', 'User Updated successfully.');
        } catch (\Exception $e) {
            return back()->with('status','Their is a problem while updating users!');
        }
    }else{
        return back();
    }
    }
    public function AddModal(){
        return redirect('users')->with('show','Add');
    }
    public function ExtraModal(){
        return redirect('users')->with('show','Extra');
    }
    public function ExtraUsers(Request $req){
        $req->validate(['Users'=>'numeric|digits_between:1,99999999999999']);

        try{

            Stripe\Stripe::setApiKey("REMOVED_SECRET");
            Stripe\Charge::create([
                "amount" => (int)$req->Users * 1000,
                "currency" => "usd",
                "source" => $req->stripeToken,
                "description" => "User Purchase"
            ]);
            $agency = agency::find(session('agency'));
            $agency->userLimit = $agency->userLimit + (int)$req->Users;
            $agency->update();
            return back()->with('status','User Purchased Successfully.');
        }catch(\Exception $e){
            return back()->with('status','Their is a problem while Purchasing Users.');
        }



    }
    public function updatePassword(Request $req){
        $req->validate([
            'id'=>'required|exists:users,id',
            'updatepassword'=>'required|min:8|confirmed',

        ]);
        $user = User::find($req->id);
        if($user->agencyId == session('agency') ){
            try{
                $user->password = Hash::make($req->updatePassword);
                $user->update();
                return back()->with('status','password updated successfully.');
            }catch(\Exception $e){
                return back()->with('status','Their is a problem while updating password!');

            }

        }else{
            return back();
        }
    }
    public function updateSignature(Request $req){
        $req->validate([
            'id'=>'required|exists:users,id',

        ]);
        $user = User::find($req->id);
        if($user->agencyId == session('agency') ){
            try{
                $user->signature = $req->signature;
                $user->update();
                return back()->with('status','signature updated successfully.');
            }catch(\Exception $e){
                return back()->with('status','Their is a problem while updating signature!');

            }

        }else{
            return back();
        }
    }
     public function importView(Request $request)
    {
        return view('importFile');
    }

    public function import(Request $request)
    {
        Excel::import(new ImportUser, $request->file('file')->store('files'));
        return redirect()->back();
    }

    public function exportUsers(Request $request)
    {
        return Excel::download(new ExportUser, 'users.xlsx');
    }

}
