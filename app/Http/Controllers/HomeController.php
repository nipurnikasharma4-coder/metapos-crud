<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\BannerManagement;
use App\Models\About;
use App\Models\Master;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    
    public function index()
    {
        $masters = Master::where('status',1)->get();
        $banners = BannerManagement::where('status', 1)->get();
        $services = Service::where('status', 1)->get();
        
        $masters = Master::where('status',1)->get();
        $abouts= About::where('status',1)->get();
       
        return view('home', compact('abouts','banners','masters','services'));
    }
}
