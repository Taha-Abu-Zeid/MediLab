<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $users = User::get(['id', 'name', 'email']);
        $users = User::select('id', 'name', 'email', 'slug')->paginate(5);
        return view('users.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        //
        // $request = new UserRequest ;
        User::create($request->validated());
        noty()->success('User has been stored successfully');
        return to_route('users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
        $user->load('blogs');
        return view('users.show', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
        return view('users.edit', ['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        //
        $data = $request->validated();
        $user->update($data);
        noty()->success('User has been updated successfully');
        return to_route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
        $user->delete();
        noty()->success('User has been deleted successfully');
        return to_route('users.index');
    }
    public function trashed(User $user)
    {
        $trasheds = $user->onlyTrashed()->get();
        return view('users.trashed', ['trasheds' => $trasheds]);
    }
    public function restore(User $user)
    {
        dd($user);
        $user->restore();
        noty()->success('User has been resotred successfully');
        return to_route('users.index');
    }
}
