<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    function addData(Request $req){
        $contact = new Contact();
        $contact->firstName = $req->firstName;
        $contact->middleName = $req->middleName;
        $contact->lastName = $req->lastName;
        $contact -> sex=$req->sex;
        $contact -> dateOfBirth=$req->dateOfBirth;
        $contact -> passportNo=$req->passportNo;
        $contact -> phoneNumber=$req->phoneNumber;
        $contact -> emailAddress=$req->emailAddress;
        $contact -> referredBy=$req->referredBy;
        $contact -> branch=$req->branch;
        $contact -> marketingManager=$req->marketingManager;
        $contact -> visaHold=$req->visaHold;
        $contact -> street=$req->street;
        $contact -> district=$req->district;
        $contact -> state=$req->state;
        $contact -> postCode=$req->postCode;
        $contact -> country=$req->country;
        $contact -> category=$req->category;
        $contact -> description=$req->description;
        $contact->save();
        return redirect('contacts')->with('status','Data Added Successfully.');
    }
    
    public function destroyData($id){
        $category = User::Find($id);
        $category->delete();
        return redirect('/users');
    }

}
