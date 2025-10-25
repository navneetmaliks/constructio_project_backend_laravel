<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TempImageController extends Controller
{
    public function storeImage(Request $request)
    {
        // Validate the incoming request
        $validate = Validator::make($request->all(), [
            'image' => 'required|mimes:png,jpg,jpeg,gif|image|max:5148', // max 5MB
        ]);
        if ($validate->fails()) {
            return response()->json(['status' => false, 'errors' => $validate->errors()], 422);
        }

        // Handle the uploaded image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $imageName = uniqid() . '.' . $extension;

            $image->storeAs('temp_images',  $imageName,'public');
            $smallImagePath = public_path('temp_images_thumb/' . $imageName);
            $manager = new ImageManager(Driver::class);
            $smallimage = $manager->read($image);
            $smallimage->coverDown(300, 200);
            $smallimage->save($smallImagePath);

            $imageModel = new \App\Models\TempImage();
            $imageModel->name = $imageName;
            $imageModel->save();

            return response()->json(['status' => true, 'data' => $imageModel,'message'=>'Image uploaded successfully'], 200);
        }

        return response()->json(['status' => false, 'message' => 'No image uploaded'], 400);
    }
}
