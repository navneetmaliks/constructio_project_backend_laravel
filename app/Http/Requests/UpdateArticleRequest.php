<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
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
            'title'=>'required|string|max:255',
            'slug'=>'sometimes|string|unique:articles,slug,'.$this->route('id'),
            'content'=>'required|string',
            'status'=>'sometimes|boolean',
            'auther'=>'sometimes|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required'=>'Title is required',
            'title.max'=>'Title may not be greater than 255 characters',
            'content.required'=>'Content is required',
             'slug.unique'=>'Slug must be unique',
            'status.boolean'=>'Status must be true or false',
            'auther.max'=>'Auther may not be greater than 255 characters',
            
        ];
    } 
}
