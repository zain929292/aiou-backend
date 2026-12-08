<?php

namespace App\Http\Requests\Resources;

use Illuminate\Foundation\Http\FormRequest;

class StoreResourceRequest extends FormRequest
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
                'integer',
                'exists:programs,id',
            ],
            'course_code' => [
                'required',
                'string',
                'max:255',
            ],
            'course_title' => [
                'required',
                'string',
                'max:255',
            ],
            'pdf_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:2048',
            ],
        ];
    }
}
