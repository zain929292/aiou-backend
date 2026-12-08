<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class UserFilter
{
    public function apply(Builder $query, Request $request): Builder
    {
        return $query
                ->when($request->filled('role') , function($q) use ($request) 
                {
                    $q->whereHas('roles', function($q)use ($request)
                    {
                          $q->where('name' , $request->role);
                    });
                })
                ->when($request->filled('name'), function($q) use ($request)
                {
                    $q->where('name' ,'like' ,'%' . $request->name .'%');
                })
                ->when($request->filled('email'), function($q) use ($request)
                {
                    $q->where('email' ,'like' ,'%' . $request->email .'%');
                })
                ->when($request->filled('phone'), function($q) use ($request)
                {
                    $q->where('phone' ,'like' ,'%' . $request->phone .'%');
                })
                ->when($request->filled('status'), function($q) use ($request)
                {
                    $q->whereHas('staff', function($q) use ($request)
                    {
                        $q->where('status' , $request->status);
                    });
                });
    }
}