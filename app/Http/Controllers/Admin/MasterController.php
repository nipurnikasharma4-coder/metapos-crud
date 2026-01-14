<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Master;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function Index(){
        $master = Master::find(1);
        $allslides = Master::paginate(3);
        return view('admin/master_slide/masterhome',compact('master','allslides'));
    }
    public function Add(Request $request){        
        $data = new Master();
        $data->title =$request->title; 
        $data->short_title =$request->short_title; 
        $data->status = $request->status;           
        $data->save();
        return redirect()->back();
    }
    public function Edit($id){
        $allslides = Master::find ($id);
        return view('admin.master_slide.masteredit',compact('allslides'));
    }
    public function Update(Request $request, $id){ 
        Master::where('id')->update([            
            'title' => $request->title,
            'short_title' =>$request->short_title,            
            'status'=>$request->status,
            ]);            
            return redirect('/admin/master');
    }
}
