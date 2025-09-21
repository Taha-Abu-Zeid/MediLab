<?php

namespace App\Http\Controllers\API;

use App\Helpers\ApiResponse;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\UserRequest;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::get();
        return  ApiResponse::sendResponse(UserResource::collection($users));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        //

        $user = User::create($request->validated());
        return response()->json([
            'data' => new UserResource($user),
            'status' => 201
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
        $user->load('blogs');
    //    return ApiResponse::sendResponse($user);
       return ApiResponse::sendResponse(new UserResource($user));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
