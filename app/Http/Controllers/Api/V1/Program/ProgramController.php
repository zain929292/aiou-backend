<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Http\Requests\Program\StoreProgramRequest;
use App\Http\Requests\Program\UpdateProgramRequest;
use App\Http\Resources\ProgramResource;
use App\Models\Program\Program;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Throwable;

class ProgramController extends Controller
{
    use ApiResponseTrait;
    public function index(Request $request)
    {
        try{
            $query = Program::query()->orderBy('id','asc');

            if($request->filled('id'))
                {
                    $program = $query->findOrFail($request->id);

                    return $this->successResponse(
                        'Program retrieved successfully',
                         ProgramResource::make($program)
                    );
                }
            
            $limit = $this->getLimit($request);
            $programs = $query->paginate($limit);

            return $this->paginatedResponse(
                'Program retrieved successfully',
                 ProgramResource::collection($programs),
                 $programs
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                $e->getMessage(),
            );
        }
    }
    public function store(StoreProgramRequest $request)
    {
        try{
            $validated = $request->validated();
            $program = Program::create($validated);

            return $this->successResponse(
                'Program created successfully',
                 ProgramResource::make($program),
                 201
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                $e->getMessage(),
            );
        }
    }
    public function update(UpdateProgramRequest $request,string $id)
    {
        try{
            $validated= $request->validated();
            $program = Program::findOrFail($id);
            $program->update($validated);
            
            return $this->successResponse(
                'Program Updated Successfully',
                 ProgramResource::make($program->fresh())
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                $e->getMessage(),
            );
        }
    }
    public function destroy($id)
    {
        try{
            $program = Program::findOrFail($id);
            $program->delete();

            return $this->successResponse(
                "Program deleted successfully",
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                $e->getMessage(),
            );
        }
    }
}

