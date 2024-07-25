<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
                'name' => 'required|min:1|max:100',
                'bio' => 'required|max:220',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif',
                'staff' => 'nullable|array',
                'teachers' => 'nullable|array',
                'students' => 'nullable|array',
        ];
    }
    public function messages()
        {
            return [
                'name.required' => 'Please enter the group name.',
                'name.min' => 'The group name must be at least one character.',
                'name.max' => 'The group name may not be greater than 100 characters.',
                'bio.max' => 'The group bio may not be greater than 220 characters.',
                'bio.required' => 'The group bio is required.',
                'image.required' => 'Please choose an image for the group.',
                'image.image' => 'The uploaded file must be an image.',
                'image.mimes' => 'The image must be in JPEG, PNG, JPG, or GIF format.',
                'image.max' => 'The image size must not exceed :max KB.',
            ];
        }
}
