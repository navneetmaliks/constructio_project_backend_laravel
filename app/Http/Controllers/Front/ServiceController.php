<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    

    //this method will be used to fetch all active services for the front end
    public function index(){
        $services = Service::where('status', 1)->orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true, 'services' => $services], 200);
    }

    //this method will be used to fetch latest 4 active services for the front end home page
    public function latestServices(){
        $services = Service::where('status', 1)->orderBy('created_at', 'desc')->take(4)->get();
        return response()->json(['status' => true, 'services' => $services], 200);
    }
}
