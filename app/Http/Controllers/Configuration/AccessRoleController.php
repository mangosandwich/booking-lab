<?php

namespace App\Http\Controllers\Configuration;

use App\DataTables\Configuration\RoleDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Models\Configuration\Menu;
use App\Models\Role;
use App\Repositories\MenuRepository;
use Illuminate\Http\Request;

class AccessRoleController extends Controller
{
    public function __construct(protected MenuRepository $menuRepository)
    {
        $this->menuRepository = $menuRepository;

    }
    /**
     * Display a listing of the resource.
     */
    public function index(RoleDataTable $dataTable)
    {
        return $dataTable->render('pages.configuration.access-role');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $roles=Role::where('id','!=',$role->id)->get()->pluck('name','id');

        return view('pages.configuration.access-role-form', [
            'data'=>$role,
            'menus'=>$this->menuRepository->getMyMenuWithPermission(),
            'roles'=>$roles,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $roles=Role::where('id','!=',$role->id)->get()->pluck('name','id');

        return view('pages.configuration.access-role-form', [
            'data'=>$role,
            'action'=>route('configuration.access-role.update',$role->id),
            'menus'=>$this->menuRepository->getMyMenuWithPermission(),
            'roles'=>$roles,
        ]);
    }

    public function getPermissionsByRole(Role $role)
    {
        return view('pages.configuration.access-role-items', [
            'data'=>$role,
            'menus'=>$this->menuRepository->getMyMenuWithPermission(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $role->syncPermissions($request->permissions);
        return responseSuccess(true);
    }
}
