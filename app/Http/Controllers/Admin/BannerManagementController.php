<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannerManagement;
use Illuminate\Http\Request;

class BannerManagementController extends Controller
{
    public function index(){
        $homeslide = BannerManagement::find(1);
        $allslides = BannerManagement::get();
        return view ('admin.banner.banner',compact('allslides','homeslide'));
    }
    public function add(Request $request)
    {
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/home_slide/'), $name_gen);
            $image_name ='upload/home_slide/'.$name_gen;
        }else{
            $image_name='';
        }
        $homeslide= new BannerManagement;    
        
        $homeslide->title =$request->title;
        $homeslide->short_title = $request->short_title;
        $homeslide->description = $request->description;
        $homeslide->home_slide=$image_name;
        $homeslide->status = $request->status ??1;
        $homeslide->save();
        return redirect()->back();
    } 
    public function edit($id){
        $allslides = BannerManagement::find($id);       
        return view('admin.banner.banner_edit',compact('allslides'));
    }
    

    public function Update(Request $request){
        $slide_id =$request->id;
        $sliders=BannerManagement::where('id',$slide_id)->first();
       
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/home_slide/'), $name_gen);
            $save_url ='upload/home_slide/'.$name_gen;           
        }
        else{
            $save_url=$sliders->home_slide;
        }
       
         BannerManagement::where('id',$slide_id)->update([
                
                'title'=>$request->title,
                'short_title'=>$request->short_title,
                'description' => $request->description,
                'status' =>$request->status,
                'home_slide'=>$save_url,
            ]);
            
            return redirect('/admin/banner');
    }    
}