<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\emailTemplate;
use App\Models\User;
use App\Models\agency;

class emailTemplateController extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $email = emailTemplate::where('agencyId','=',session('agency'))->get();
        return view('emailTemplates', ['email' => $email,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function add(Request $req)
    {
        $email = new emailTemplate();
        try {
            $email->subject = $req->subject;
            $email->Message = $req->Message;
            $email->agencyId = session('agency');
            $email->save();
            return back()->with('status', 'Template Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Adding Template!');
        }
    }
    public function delete($id)
    {
        $email = emailTemplate::find($id);
        try {
            $email->delete();
            return back()->with('status', 'Template Deleted Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while deleting template!');
        }
    }
    public function edit($id){
        $email = emailTemplate::find($id);
        return response()->json([
            'status'=>200,
            'email'=>$email,
        ]);
    }
    public function update(Request $req){
        $email = emailTemplate::find($req->id);
        try {
            $email->subject = $req->subject;
            $email->Message = $req->Message;
            $email->update();
            return back()->with('status', 'Template Updated Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while updating template!');
        }
    }
}
