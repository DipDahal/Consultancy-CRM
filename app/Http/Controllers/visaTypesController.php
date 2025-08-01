<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\User;
use App\Models\agency;
use App\Models\visaTypes;
use Illuminate\Http\Request;
use App\Models\visaTypeDocument;


class visaTypesController extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->first();
        $Agency = agency::find(session('agency'));
        $visaTypes = visaTypes::where('agencyId', '=', session('agency'))->get();
        return view('visaTypes', ['visa' => $visaTypes, 'AuthUser' => $AuthUser, 'Agency' => $Agency]);
    }
    public function add(Request $req)
    {
        $checklist = array_filter($req->checklist);
        $checklist = implode(",", $checklist);
        $visaTypes = new visaTypes();
        try {
            $visaTypes->type = $req->type;
            $visaTypes->class = $req->class;
            $visaTypes->immigrationFee = $req->immigrationFee;
            $visaTypes->serviceFee = $req->serviceCharge;
            $visaTypes->checklist = $checklist;
            $visaTypes->agencyId = session('agency');
            $visaTypes->save();
            return back()->with('status', 'Visa type added successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while adding Visa type.');
        }
    }
    public function edit($id)
    {
        $visaTypes = visaTypes::find($id);
        if($visaTypes->count() > 0){

            if ($visaTypes->agencyId == session('agency')) {

                return response()->json([
                    'status' => 200,
                    'visa' => $visaTypes
                ]);
            } else {
                return back();
            }
        }else{
            return back();
        }
    }
    public function update(Request $req)
        {
            $req->validate([
                'id'=>'required|exists:visatypes,id'
            ]);
        $checklist = array_filter($req->checklist);
        $checklist = implode(",", $checklist);
        $visaTypes = visaTypes::find($req->id);
        if ($visaTypes->agencyId == session('agency')) {
            try {
                $visaTypes->type = $req->type;
                $visaTypes->class = $req->class;
                $visaTypes->immigrationFee = $req->immigrationFee;
                $visaTypes->serviceFee = $req->serviceCharge;
                $visaTypes->checklist = $checklist;
                $visaTypes->update();
                return back()->with('status', 'Visa type Updated successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while Updating Visa type.');
            }
        } else {
            return back();
        }
    }
    public function delete($id)
    {
        $visaTypes = visaTypes::find($id);
        if($visaTypes->count() > 0){

            if ($visaTypes->agencyId == session('agency')) {
                try {
                    $visaTypes->delete();
                    return back()->with('status', 'Visa type deleted successfully.');
                } catch (\Exception $e) {
                    return back()->with('status', 'Their is a problem while deleting Visa type.');
                }
            } else {
                return back();
            }
        }else{
            return back();
        }
    }
    public function upload(Request $req){
        $validator = Validator::make($req->all(), [
            'id' => 'required|exists:visatypes,id',
            'type' => 'required',

        ]);
        if ($validator->fails())
        {
            return response()->json(['status'=>'some error occured!','error'=>true]);
        }else{
            $visatypes = visaTypes::find($req->id);
            if($visatypes->agencyId == session('agency')){
                $fileName = time().$req->file->getClientOriginalName().$req->type.'-crm.'.$req->file->getClientOriginalExtension();
                $req->file->move(public_path('/VisaDocuments'),$fileName);
                $document = new visaTypeDocument();
                $document->type = $req->type;
                $document->path = '/VisaDocuments/'.$fileName;
                $document->visatypeId = $req->id;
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
