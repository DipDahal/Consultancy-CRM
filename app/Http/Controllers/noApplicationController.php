<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\lead;
use App\Models\User;
use App\Models\agency;
use App\Models\application;


class noApplicationController extends Controller
{
    public function index(){
         $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $client = lead::whereNotIn('id',application::select('clientId'))->where('status','=','2')->get();
        return view('noApplication',['client'=>$client,'AuthUser'=>$AuthUser,'Agency'=>$Agency]);
        // echo $client;
    }
}
