<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResourceResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'program_id' => $this->program_id,
            'course_code' => $this->course_code,
            'course_title' => $this->course_title,
            'pdf_file' => $this->pdf_file ? asset('storage/'.$this->pdf_file) : null,
        ];
    }
}
