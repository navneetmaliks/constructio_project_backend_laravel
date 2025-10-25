<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Service;
use App\Models\TempImage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->get();
        return response()->json(['status' => true, 'services' => $services], 200);
    }

    public function storeService(ServiceRequest $request)
    {
        
        if(!$request->validated()){
            return response()->json(['status' => false, 'errors' => $request->errors()], 422);
        }
        $model = new Service();
        $model->title = $request->input('title');
        $model->slug = Str::slug($request->input('slug'));
        $model->short_description = $request->input('short_description', '');
        $model->description = $request->input('description', '');
        //add the service image if provided
        if($request->imageId>0){
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage) {
                $model->image = $tempImage->name;
            }
        }
        if ($model->save()) {
            return response()->json(['status' => true, 'message' => 'Service created successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to create service'], 500);
        }


    }

    public function updateService(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:services,slug,' . $id,
        ]);
        if ($validate->fails()) {
            return response()->json(['status' => false, 'errors' => $validate->errors()], 422);
        }
        $model = Service::find($id);
        if (!$model) {
            return response()->json(['status' => false, 'message' => 'Service not found'], 404);
        }
        $model->title = $request->input('title');
        $model->slug = Str::slug($request->input('slug'));
        $model->short_description = $request->input('short_description', '');
        $model->description = $request->input('description', '');
        $model->status = $request->input('status', $model->status);
        //update the service image if provided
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
            return response()->json(['status' => true, 'message' => 'Service updated successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to update service'], 500);
        }
    }

    public function showService($id)
    {
        $service = Service::find($id);
        if ($service) {
            return response()->json(['status' => true, 'service' => $service], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Service not found'], 404);
        }
    }

    public function deleteService($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['status' => false, 'message' => 'Service not found'], 404);
        }
        if ($service->delete()) {
            return response()->json(['status' => true, 'message' => 'Service deleted successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to delete service'], 500);
        }
    }  
    
    
}
