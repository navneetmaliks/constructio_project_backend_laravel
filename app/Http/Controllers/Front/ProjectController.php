<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(){
        $projects=Project::where('status',1)->orderBy('created_at','desc')->get();
        return response()->json(['status' => true,'projectsCount'=>count($projects), '
            projects' => $projects], 200);  
        }

        public function getLatestProjects(){
            $projects=Project::where('status',1)->orderBy('created_at','desc')->take(4)->get();
            return response()->json(['status' => true,'projectsCount'=>count($projects), 'projects' => $projects], 200);  
            }   

}
