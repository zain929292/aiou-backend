<?php

namespace App\Http\Requests\Program;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProgramRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'sometimes',
                'string',
                'max:255'
                ],
            'slug' => [
                'required',
                'sometimes',
                'string',
                'max:255',
                'unique:programs,slug'
                ],
        ];
    }
}
