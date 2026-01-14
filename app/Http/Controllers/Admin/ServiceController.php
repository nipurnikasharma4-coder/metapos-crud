<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(){
        $service = Service::find(1);
        $allslides = Service::paginate(3);
        // dd($allslides);
        return view('admin.service.service',compact('service','allslides'));        
    }
    public function add(Request $request)
    {
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/service_slide/'), $name_gen);
            $image_name ='upload/service_slide/'.$name_gen;
        }else{
            $image_name='';
        }
        
        $slide= new Service;        
        $slide->description = $request->description;
        $slide->detail = $request->detail; 
        $slide->status = $request->status;       
        $slide->image=$image_name;        
        $slide->save();
        return redirect()->back();
    }
    public function edit($id){
        $allslides = Service::find($id);  
        return view('admin.service.service_edit',compact ('allslides'));
    }
    public function update(Request $request){
        $slide_id =$request->id;
        $sliders=Service::where('id',$slide_id)->first();
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/service_slide/'), $name_gen);
            $save_url ='upload/service_slide/'.$name_gen;
        }else{
            $save_url=$sliders->image;
        }
        
        Service::where('id',$slide_id)->update([
                
                
                'description' => $request->description,
                'detail' => $request->detail,
                'status' => $request->status,
                'image'=>$save_url,
                
            ]);            
            return redirect('/admin/service');
        }        
}
