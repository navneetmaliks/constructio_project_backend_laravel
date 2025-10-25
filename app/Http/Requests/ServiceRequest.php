<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
            'slug' => 'required|string|max:255|unique:services,slug',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Please Enter Title.',
            'title.max' => 'Title may not be greater than 255 characters.',
            'slug.required' => 'Please Enter Slug.',
            'slug.unique' => 'The slug has already been taken.',
        ];
    }
}
