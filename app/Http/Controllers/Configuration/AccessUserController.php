<?php

namespace App\Http\Controllers\Configuration;

use App\DataTables\Configuration\UserDataTable;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\MenuRepository;
use Illuminate\Http\Request;

class AccessUserController extends Controller
{

    public function __construct(protected MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('pages.configuration.access-user');
    }

    public function getPermissionsByUser(User $user)
    {
        return view('pages.configuration.access-user-items', [
            'data'=>$user,
            'menus'=>$this->menuRepository->getMyMenuWithPermission(),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('pages.configuration.access-user-form', [
            'data'=>$user,
            'users'=>User::where('id', '!=', $user->id)->get()->pluck('id', 'name'),
            'menus'=>$this->menuRepository->getMyMenuWithPermission()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('pages.configuration.access-user-form', [
            'data'=>$user,
            'action'=>route('configuration.access-user.update', $user->id),
            'users'=>User::where('id', '!=', $user->id)->get()->pluck('id', 'name'),
            'menus'=>$this->menuRepository->getMyMenuWithPermission()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $user->syncPermissions($request->permissions);
        return responseSuccess(true);
    }

}
