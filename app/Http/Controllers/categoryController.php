<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use Exception;
use App\Models\User;
use App\Models\agency;
use PhpParser\Node\Stmt\TryCatch;

class categoryController extends Controller
{
    public function index(){
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $categories = category::where('agencyId','=',session('agency'))->get();
        return view('category',['categories'=>$categories,'AuthUser'=>$AuthUser[0],'Agency'=>$Agency]);
    }
    public function add(Request $req){
        $categories = new category;
        $req->validate([
            'name'=>'required|unique:category,title',
        ]);
        try{
            $categories->title = $req->name;
            $categories->agencyId = session('agency');
            $categories->save();
            return back()->with('status','Category Added Successfully.');
        }catch(\Exception $e){
            return back()->with('status','Thier is a problem while Adding Category!');
        }
    }
    public function delete($id){
        $categories=category::find($id);
        try{
            $categories->delete();
            return back()->with('status','Category Deleted Successfully.');
        }catch(\Exception $e){
            return back()->with('status','Thier is a problem while Deleting Category!');
        }
    }
    public function edit($id){
        $categories=category::find($id);
        return response()->json([
            'status'=>200,
            'category'=>$categories,
        ]);
    }
}
