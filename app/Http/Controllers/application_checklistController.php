<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\application_checklist;
use App\Models\User;
use App\Models\agency;

class application_checklistController extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName','=',session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $application_checklist = application_checklist::where('agencyId','=',session('agency'))->get();
        return view('applicationChecklist',['checklist'=>$application_checklist,'AuthUser'=>$AuthUser,'Agency'=>$Agency]);
    }
    public function add(Request $req)
    {
        $checklist = array_filter($req->checklist);
        $checklist = implode(",", $checklist);
        try {
            $application_checklist = new application_checklist();
            $application_checklist->agencyId = session('agency');
            $application_checklist->type = $req->type;
            $application_checklist->checklist = $checklist;
            $application_checklist->save();
            return back()->with('status', 'Application checklist added successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while adding Checklist.');
        }
    }
    public function edit($id){
        $application_checklist = application_checklist::find($id);
        return response()->json([
            'status'=>200,
            'checklist'=> $application_checklist
        ]);
    }
    public function update(Request $req){
        $checklist = array_filter($req->checklist);
        $checklist = implode(",", $checklist);
        try {
            $application_checklist = application_checklist::find($req->id);
            $application_checklist->type = $req->type;
            $application_checklist->checklist = $checklist;
            $application_checklist->update();
            return back()->with('status', 'Application checklist Edited successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while Editing Checklist!');
        }
    }
    public function delete($id){
        try{
        $application_checklist = application_checklist::find($id);
        $application_checklist->delete();
        return back()->with('status','Checklist deleted successfully.');
        }
        catch(\Exception $e){

            return back()->with('status', 'Their is a problem while deleting Checklist!');
        }

    }
}
