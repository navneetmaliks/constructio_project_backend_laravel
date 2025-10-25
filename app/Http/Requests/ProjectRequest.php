<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:project,slug',
            'imageId' => 'sometimes|integer',
            'short_description' => 'sometimes|string',
            'description' => 'sometimes|string',
            'construction_type' => 'sometimes|string|max:255',
            'sector' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Please Enter Title.',
            'title.max' => 'Title may not be greater than 255 characters.',
            'slug.required' => 'Please Enter Slug.',
            'slug.unique' => 'The slug has already been taken.',
            'imageId.integer' => 'Please Select Project Image.',
            'short_description.string' => 'Short Description must be a string.',
            'description.string' => 'Description must be a string.',
            'construction_type.max' => 'Construction Type may not be greater than 255 characters.',
            'sector.max' => 'Sector may not be greater than 255 characters.',
            'location.max' => 'Location may not be greater than 255 characters.',
        ];
    }   
}
