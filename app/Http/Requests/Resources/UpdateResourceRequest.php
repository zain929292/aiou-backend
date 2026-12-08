<?php

namespace App\Http\Requests\Resources;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResourceRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program_id' => [
                'required',
                'sometimes',
                'integer',
                'exists:programs,id',
            ],
            'course_code' => [
                'required',
                'sometimes',
                'string',
                'max:255',
            ],
            'course_title' => [
                'required',
                'sometimes',                
                'string',
                'max:255',
            ],
            'pdf_file' => [
                'required',
                'sometimes',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ];
    }
}
