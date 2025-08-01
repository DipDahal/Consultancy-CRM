<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\branch;
use App\Models\User;
use App\Models\agency;



class branchcontroller extends Controller
{
    public function index(){
        $AuthUser = User::where('userName','=',session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $branches = branch::where('agencyId','=',session('agency'))->get();
        return view('branch',['branches'=>$branches,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function view($id){
        $branch = branch::find($id);
        return response()->json([
            'status'=>200,
            'branch'=>$branch,
        ]);
    }
    public function add(Request $request){

        // $request-> validate(
        //     [
        //         'Branch-name'=>'required|unique:branch,name',
        //         'Branch-phone'=>'required|max:10|min:10',
        //         'Branch-Email'=>'required|email|unique:branch,email',
        //         'Branch-street'=>'required',
        //         'Branch-subrub'=>'required',
        //         'Branch-state'=>'required',
        //         'Branch-postcode'=>'required',
        //         'Branch-country'=>'required',
        //     ]);
        try{
            $branch = new branch();
            $branch->name=$request->post('Branch-name');
            $branch->phone=$request->post('Branch-phone');
            $branch->email=$request->post('Branch-Email');
            $branch->website=$request->post('Branch-website');
            $branch->invoice=$request->post('Invoice-to');
            $branch->agent=$request->post('Agent-Description');
            $branch->street=$request->post('Branch-street');
            $branch->state=$request->post('Branch-state');
            $branch->postcode=$request->post('Branch-postcode');
            $branch->country=$request->post('Branch-country');
            $branch->subrub=$request->post('Branch-subrub');
            $branch->addedby= session('LoggedIn');
            $branch->agencyId= session('agency');
            $branch->save();
            return redirect('branch')->with('status','Branch Added Successfully.');
        }
        catch(\Exception $e){
            return redirect('branch')->with('status','Their is a problem while adding branch ! Try again later.');
        }







    }
    public function delete($id){
        try{

            $branch=branch::find($id);
            $branch->delete();
            return back()->with('status','Branch Deleted Successfully.');
        }catch(\Exception $e){
            return back()->with('status','Their is a problem while deleting branch!');
        }
    }
    public function edit($id){

        $branch = branch::find($id);
        return response()->json([
            'status'=>200,
            'branch'=>$branch,
        ]);
    }
    public function update(Request $request){
        $branchId = $request->post('Branch-id');

        $branch = branch::find($branchId);
        $request-> validate(
            [
                'Branch-name'=>'required|unique:branch,name,'. $branch->id,
                // 'Branch-phone'=>'required|numeric|max:11|min:10',
                'Branch-Email'=>'required|email|unique:branch,email,'. $branchId,
                'Branch-street'=>'required',
                'Branch-subrub'=>'required',
                'Branch-state'=>'required',
                'Branch-postcode'=>'required',
                'Branch-country'=>'required',
                'Branch-id'=>'required'
            ]);
    try{
        $branch->name=$request->post('Branch-name');
        $branch->phone=$request->post('Branch-phone');
        $branch->email=$request->post('Branch-Email');
        $branch->website=$request->post('Branch-website');
        $branch->invoice=$request->post('Invoice-to');
        $branch->agent=$request->post('Agent-Description');
        $branch->street=$request->post('Branch-street');
        $branch->state=$request->post('Branch-state');
        $branch->postcode=$request->post('Branch-postcode');
        $branch->country=$request->post('Branch-country');
        $branch->subrub=$request->post('Branch-subrub');
        $branch->update();
        return back()->with('status','Branch Updated Successfully.');
    }
    catch(\Exception $e){
        return back()->with('status','Their is a problem while Updating branch ! Try again later.');
    }

    }
}
