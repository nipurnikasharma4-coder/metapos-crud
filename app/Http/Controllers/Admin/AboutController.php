<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    
    public function index(){
        $about = About::find(1);
        $allslides = About::get();
        // dd($allslides);
        return view('admin.about_slide.about_slide_all',compact('about','allslides'));
        
    }
    public function add(Request $request)
    {
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            $image->move(public_path('upload/about_slide/'), $name_gen);
            $image_name ='upload/about_slide/'.$name_gen;
        }else{
            $image_name='';
        }
        $aboutslide= new About;
        
        $aboutslide->description = $request->description;
        $aboutslide->detail= $request->detail;
        $aboutslide->status = $request->status;
        $aboutslide->image=$image_name;
        $aboutslide->save();
        return redirect()->back();
    }
    public function edit($id){
        $allslides = About::find($id);  
        return view('admin.about_slide.edit',compact ('allslides'));
    }
    public function Update(Request $request){
        $slide_id =$request->id;
        $sliders=About::where('id',$slide_id)->first();
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
             $image->move(public_path('upload/about_slide/'), $name_gen);
            $save_url ='upload/about_slide/'.$name_gen;
        }else{
            $save_url=$sliders->image;
        }
        About::where('id',$slide_id)->update([
                
                
                'description' =>$request->description,
                'detail' => $request->detail,
                'status' => $request->status,
                'image'=>$save_url,
            ]);

            // dd($fdfd);
            
            return redirect('/admin/about');
    }
        
}
