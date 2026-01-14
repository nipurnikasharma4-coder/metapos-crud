<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function Index(){
        $client = Setting::find(1);
        $allslides = Setting::get();
        return view('admin.setting_slide.settinghome',compact('client','allslides'));
    }
    public function Add(Request $request){
        if ($request->file('image')) {
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('upload/setting_slide/'), $name_gen);
            $image_name = 'upload/setting_slide/' . $name_gen;
        } else {
            $image_name = '';
        }
        $data = new Setting();
        $data->email =$request->email;
        $data->phone =$request->phone;
        $data->description = $request->description;
        $data->address =$request->address; 
        $data->facebook_link = $request->facebook_link;
        $data->twitter_link = $request->twitter_link;
        $data->whatsapp_link = $request->whatsapp_link;
        $data->instagram_link = $request->instagram_link;       
        $data->image = $image_name;     
        $data->save();
        return redirect()->back();
    }
    public function Edit($id){
        $allslides = Setting::find ($id);
        return view('admin.setting_slide.settingedit',compact('allslides'));
    }
    public function Update(Request $request, $id)
{
    $slide_id =$request->id;
        $sliders=Setting::where('id',$slide_id)->first();
        if($request->file('image')){
            $image = $request->file('image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            // Image::make($image)->resize(636,852)->save('upload/home_slide/'.$name_gen);
             $image->move(public_path('upload/setting_slide/'), $name_gen);
            $save_url ='upload/setting_slide/'.$name_gen;
        }else{
            $save_url=$sliders->image;
        }
        Setting::where('id',$slide_id)->update([
            'email' => $request->email,            
            'phone' => $request->phone,
            'description' =>$request->description,
            'address' => $request->address,
            'facebook_link' => $request->facebook_link,
            'twitter_link' => $request->twitter_link,
            'whatsapp_link' => $request->whatsapp_link,
            'instagram_link' => $request->instagram_link,            
            'image' => $save_url,
            'status' => $request->status,            
            ]);            
            return redirect('/admin/settings');
    }
}