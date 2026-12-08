<?php

namespace App\Models\Program;

use App\Models\Resource\Resource;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];
    public function resources()
    {
        return $this->hasMany(Resource::class);
    }

}
