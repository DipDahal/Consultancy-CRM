<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdvanceSearch extends Controller
{
    //
    public function contactsearch(){
        $contacts = Contact::all();
        return view('contacts-search',['contacts'=>$contacts]);
    }
}
