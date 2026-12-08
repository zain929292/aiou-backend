<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Filters\UserFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Throwable;

class UserController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request, UserFilter $filter)
    {

    try{
        $query = User::latest();
        $total_users = User::count();
        
        $query = $filter->apply($query, $request);
        
        if($request->filled('id'))
            {
                $user =$query->findOrFail($request->id);
                
                return $this->successResponse(
                "User Retrieved Successfully",
                UserResource::make($user),
                200
                );
            }
        
        $limit = $this->getLimit($request);
        $users = $query->paginate($limit);

            return $this->paginatedResponse(
                "User Retrieved Successfully",
                UserResource::collection($users->items()),
                $users,
                200,
                $stats = [
                    'total_users' => $total_users,
                ]
            );


    }
    catch(Throwable $e)
    {
        return $this->errorResponse(
            'Failed to retrieve User',
            $e->getMessage(),
            500
        );
    }
    }
    public function store(StoreUserRequest $request)
    {
        try
        {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);
            $user = User::create($data);

            return $this->successResponse(
                'User Created Successfuly',
                $user,
                200
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                'Failed to create User',
                $e->getMessage(),
            );
        }
    }
    public function update(UpdateUserRequest $request,string $id)
    {
        try
        {
            $user = User::findOrFail($id);
            $data = $request->validated();
            $user->update($data);

            return $this->successResponse(
                'User Updated Successfuly',
                $user->fresh(),
                200
            );
        }
        catch(Throwable $e)
        {
            return $this->errorResponse(
                'Failed to update User',
                $e->getMessage(),
            );
        }
    }
    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);
            if($user->is_role == 1)
                {
                    return $this->errorResponse(
                        "User cannot delete",
                        null,
                        401
                    );
                }
            $user->delete();

            return $this->successResponse(
                'User deleted successfully',
                null,
                200
            );

        } catch (Throwable $e) {
            return $this->errorResponse(
                'Failed to delete user',
                $e->getMessage(),
                500
            );
        }
    }
    public function restore($id)
    {
        try {
            $user = User::withTrashed()->findOrFail($id);
            if(!$user->trashed())
                {
                    return $this->errorResponse(
                        'User is not deleted, so It cannot be restore',
                        null,
                        400
                    );
                }

            $user->restore();

            return $this->successResponse(
                'User restored successfully',
                UserResource::make($user->fresh()),
                200
            );

        } catch (Throwable $e) {
            return $this->errorResponse(
                'Failed to restore user',
                $e->getMessage(),
                500
            );
        }
    }

}
