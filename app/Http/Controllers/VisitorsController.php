<?php

namespace App\Http\Controllers;

use App\Models\Visitors;
use Illuminate\Http\Request;

class VisitorsController extends Controller
{
    //
    public function index()
    {
        try {
            $users = Visitors::all();
            return view('visitors', ['users' => $users]);
        } catch (\Throwable $th) {
            return back()->withErrors(['message' => 'Sorry for Inconvinence!! Please try again']);
        }
    }
    public function store(Request $req)
    {
        try {
            $user = new Visitors();
            $user->firstName = $req->firstName;
            $user->middleName = $req->middleName;
            $user->lastName = $req->lastName;
            $user->email = $req->email;
            $user->phoneNumber = $req->phoneNumber;
            $user->comments = $req->description;
            $user->checkinDate = $req->checkinDate;
            $user->checkoutDate = $req->checkoutDate;
            $user->branch = $req->branch;
            $user->visitorType = $req->userType;
            $user->street = $req->street;
            $user->district = $req->district;
            $user->state = $req->state;
            $user->postCode = $req->postCode;
            $user->country = $req->country;
            $user->save();
            return back()->with('status', 'Visitors Data Added Successfully.');
        } catch (\Throwable $th) {
            return back()->withErrors(['status' => 'Your Image format is invalid!! Try again']);
        }
    }
}
