<?php

namespace App\Http\Controllers\Configuration;

use App\DataTables\Configuration\UserDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\UserRequest;
use App\Models\Role;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('pages.configuration.user');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.configuration.user-form', [
            'data' => new User(),
            'action' => route('configuration.users.store'),
            'roles' => Role::get()->pluck('name', 'name'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request, User $user)
    {
        $user->fill($request->only(['name', 'username', 'email']));
        $user->password = bcrypt($request->password);

        $user->markEmailAsVerified();
        $user->email_verified_at = now();
        $user->save();
        $user->assignRole($request->roles);

        return responseSuccess();
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('pages.configuration.user-form', [
            'data' => $user,
            'action' => null,
            'roles' => Role::get()->pluck('name', 'name'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('pages.configuration.user-form', [
            'data' => $user,
            'action' => route('configuration.users.update', $user->id),
            'roles' => Role::get()->pluck('name', 'name'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $user->fill($request->only(['name', 'username', 'email', 'faculty']));
        // $user->password = bcrypt($request->password);
        $user->save();
        $user->syncRoles($request->roles);

        return responseSuccess(true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->hasRole('superadmin')) {
            return responseError('You cannot delete super admin');
        }
        $user->delete();
        return responseSuccessDelete();
    }

    public function approve(User $user)
    {
        if (!$user->hasVerifiedEmail()) {
            return response()->json(['errors' => "User {$user->name} has not verified their email yet."], 422);
        }

        $user->update(['is_active' => true]);

        return responseSuccess(true);
    }
}
