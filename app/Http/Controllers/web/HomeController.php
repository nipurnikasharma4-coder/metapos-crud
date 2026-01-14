<?php
 
namespace App\Http\Controllers\web;
 use App\Models\BannerManagement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use DB;
 
class HomeController extends Controller
{
    
 
    public function index()
    {
        $banners= BannerManagement::where('status',1)->get();
        return view('frontend.index');
    }
 
    
}