<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login(Request $req){
        $submit = $req['submit']; 
        if($submit == "submit"){
            die("vu");
        //     $req-> validate([
        //         'email' => 'required',
        //         'password' => 'required'
        //     ]);
        }
        return view('login');
    }
    public function dashboard(){
        return view('index');
    }

    public function contacts(){
        return view('contacts');
    }
    public function email(){
        return view('email');
    }
   
    public function task(){
        return view('task');
    }
    public function branch(){
        return view('branch');
    }
    public function profile(){
        return view('profile');
    }
    public function agent(){
        return view('agents');
    }
    public function users(){
        return view('users');
    }
    public function useractivities(){
        return view('useractivities');
    }
    public function institutes(){
        return view('institute');
    }
    public function institutesdetails(){
        return view('instituteDetails');
    }
    public function agentdashboard(){
        return view('agent-dashboard');
    }
    public function coursesearch(){
        return view('institute-search');
    }
    public function contactsearch(){
        return view('contacts-search');
    }
   
}
