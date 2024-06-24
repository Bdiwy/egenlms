<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendMessageValidate extends FormRequest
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
        'chat_id' => 'required',
        'type' => 'nullable',
        'path' => 'nullable|mimes:pdf,doc,docx,xls,xlsx,jpeg,png,gif',
        'body' => 'required_without_all:path,size', // Body is required unless path or size is provided
        'size' => 'nullable|numeric|max:50000',
    ];
    
}


public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $body = $this->input('body');

        $sanitizedBody = $body;

        $sanitizedBody = htmlspecialchars($sanitizedBody); 
        $sanitizedBody = trim($sanitizedBody);
        $this->merge(['body' => $sanitizedBody]);
    });
}

public function messages()
{
    return [

        'type.string' => 'The type must be a string.',
        
        'path.mimes' => 'The file must be a PDF, DOC, DOCX, JPEG, PNG, or GIF.',
        
        'body.required' => 'The message is required.',
        'body.string' => 'The message must be a string.',
    ];
}

}
