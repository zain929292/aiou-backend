<?php

namespace App\Http\Controllers\Api\V1\Resources;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resources\StoreResourceRequest;
use App\Http\Requests\Resources\UpdateResourceRequest;
use App\Http\Resources\ResourceResource;
use App\Models\Resource\Resource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Throwable;

class ResourceController extends Controller
{
    use ApiResponseTrait;
    public function index(Request $request)
    {
        try{
            $query = Resource::query()->orderBy('id','asc');

            if($request->filled('id'))
                {
                    $resource = $query->findOrFail($request->id);

                    return $this->successResponse(
                        'Resource retrieved successfully',
                         ResourceResource::make($resource)
                    );
                }
            
            $limit = $this->getLimit($request);
            $resources = $query->paginate($limit);

            return $this->paginatedResponse(
                'Resource retrieved successfully',
                 ResourceResource::collection($resources),
                 $resources
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                $e->getMessage(),
            );
        }
    }
    public function store(StoreResourceRequest $request)
    {
        try{
            $validated = $request->validated();
            $pdfFile = $request->file('pdf_file')->store('resources', 'public');
            $validated['pdf_file'] = $pdfFile;
            
            $resource = Resource::create($validated);

            return $this->successResponse(
                'Resource created successfully',
                 ResourceResource::make($resource),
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
    public function update(UpdateResourceRequest $request,string $id)
    {
        try{
            $validated= $request->validated();
            $resource = Resource::findOrFail($id);
            $pdfFile = $request->file('pdf_file');
            if($pdfFile){
                
                $pdfFile = $pdfFile->store('resources', 'public');
                $validated['pdf_file'] = $pdfFile;
            }
            $resource->update($validated);
            
            return $this->successResponse(
                'Resource Updated Successfully',
                 ResourceResource::make($resource->fresh())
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
            $resource = Resource::findOrFail($id);
            $resource->delete();

            return $this->successResponse(
                "Resource deleted successfully",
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

