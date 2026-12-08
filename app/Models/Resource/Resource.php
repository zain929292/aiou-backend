<?php

namespace App\Models\Resource;

use App\Models\Program\Program;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'program_id',
        'course_code',
        'course_title',
        'pdf_file',
    ];
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
