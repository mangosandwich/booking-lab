<?php

namespace App\Http\Controllers\Configuration;

use App\DataTables\Configuration\MenuDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Configuration\Menu;
use App\Models\Permission;
use App\Repositories\IconRepository;
use App\Repositories\MenuRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Mavinoo\Batch\BatchFacade;

class MenuController extends Controller
{
    public function __construct(private MenuRepository $repository, private IconRepository $iconRepository)
    {
        $this->repository = $repository;
        $this->iconRepository = $iconRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(MenuDataTable $dataTable)
    {
        return $dataTable->render('pages.configuration.menu');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Menu $menu)
    {
        return view('pages.configuration.menu-form', [
            'action' => route('configuration.menu.store'),
            'data' => $menu,
            'mainMenus' => $this->repository->getMainMenus(),
            'icons' => $this->iconRepository->getIcons(),
        ]);
    }

    public function sort()
    {
        $menus = $this->repository->getMenus();
        $data = [];
        $i = 0;

        foreach ($menus as $mm) {
            $i++;
            $data[] = ['id' => $mm->id, 'orders' => $i];
            foreach ($mm->subMenus as $sm) {
                $i++;
                $data[] = ['id' => $sm->id, 'orders' => $i];
            }
        }

        Cache::forget('menus');
        BatchFacade::update(new Menu(), $data, 'id');
        responseSuccess(true);
    }

    private function fillData(MenuRequest $request, Menu $menu)
    {
        $menu->fill($request->validated());
        $menu->fill([
            'orders' => $request->orders,
            'icon' => $request->icon,
            'category' => $request->category,
            'main_menu_id' => $request->main_menu,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenuRequest $request, Menu $menu)
    {
        DB::beginTransaction();
        try {
            $this->fillData($request, $menu);
            $menu->save();

            foreach ($request->permissions ?? [] as $permission) {
                Permission::create([
                    'name' => $permission . " {$menu->url}",
                ])->menus()->attach($menu);
            }

            Cache::forget('menus');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            return responseError($th);
        }

        return responseSuccess();
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        return view('pages.configuration.menu-form', [
            'data' => $menu,
            'mainMenus' => $this->repository->getMainMenus(),
            'icons' => $this->iconRepository->getIcons(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return view('pages.configuration.menu-form', [
            'action' => route('configuration.menu.update', $menu->id),
            'data' => $menu,
            'mainMenus' => $this->repository->getMainMenus(),
            'icons' => $this->iconRepository->getIcons(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenuRequest $request, Menu $menu)
    {
        $this->fillData($request, $menu);
        if ($request->level_menu == 'main_menu') {
            $menu->main_menu_id = null;
        }
        $menu->save();

        Cache::forget('menus');
        return responseSuccess(true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return responseSuccessDelete();
    }
}
