<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    //this method will be used to fetch all projects for the admin panel
    public function index()
    {
        $projects = Project::orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true,'projectCount'=>count($projects), 'projects' => $projects], 200);
    }

    //this method will be used to create a new project
    public function store(ProjectRequest $request)
    {
        $request->merge(['slug' => Str::slug($request->title,'-')]);
        if(!$request->validated()){
            return response()->json(['status' => false, 'errors' => $request->errors()], 422);
        }
        $project=new Project();
        $project->title = $request->title;
        $project->slug= Str::slug($request->slug,'-');
        $project->short_description=$request->input('short_description', '');
        $project->description=$request->input('description', '');
        $project->construction_type=$request->input('construction_type', '');
        $project->sector=$request->input('sector', '');
        $project->location=$request->input('location', '');
        
        $project->status=$request->input('status', 1);
        //add the project image if provided
        if($request->imageId>0){
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage) {
                $project->image = $tempImage->name;
            }
        }       
        if($project->save()){
            return response()->json(['status' => true, 'message' => 'Project created successfully'], 200);
        }else{
            return response()->json(['status' => false, 'message' => 'Failed to create project'], 500);
        }
        
    }

    //fetch a single project details
    public function show($id)
    {
        $project = Project::find($id);
        if ($project) {
            return response()->json(['status' => true, 'project' => $project], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }
    }

    public function deleteProject($id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }
        if ($project->delete()) {
            return response()->json(['status' => true, 'message' => 'Project deleted successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to delete project'], 500);
        }
    }

    public function updateProject(ProjectRequest $request, $id)
    {
        //validate the request

        if(!$request->validated()){
            return response()->json(['status' => false, 'errors' => $request->errors()], 422);
        }

        $model = Project::find($id);
        if (!$model) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }
        $model->title = $request->input('title');
        $model->slug = Str::slug($request->input('slug'));
        $model->short_description = $request->input('short_description', '');
        $model->description = $request->input('description', '');
        $model->construction_type = $request->input('construction_type', '');
        $model->sector = $request->input('sector', '');
        $model->location = $request->input('location', '');
        $model->status = $request->input('status', $model->status);
        //update the project image if provided
        if($request->imageId>0){
            $oldImage=$model->image;
            if($oldImage){
                $oldImagePath = public_path('temp_images/' . $oldImage);
                $oldImageThumbPath = public_path('temp_images_thumb/' . $oldImage);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                if (file_exists($oldImageThumbPath)) {
                    unlink($oldImageThumbPath);
                }
            }
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage) {
                $model->image = $tempImage->name;
            }
        }
        if ($model->save()) {
            return response()->json(['status' => true, 'message' => 'Project updated successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to update project'], 500);
        }
    }
}
