<?php

namespace App\Repositories;

use App\Models\Configuration\Menu;

class MenuRepository
{
    public function getMainMenus()
    {
        return Menu::whereNull('main_menu_id')->select('id', 'name')->get()
            ->flatMap(function ($item) {
                return [$item->name => $item->id];
            });
    }

    public function getMenus()
    {
        return Menu::active()->with(['subMenus' => function ($query) {
            $query->orderBy('orders');
        }])->whereNull('main_menu_id')
            ->orderBy('orders')
            ->get();
    }

    public function getMyMenuWithPermission()
    {
        return Menu::with('permissions', 'subMenus.permissions')->whereNull('main_menu_id')->get();
    }
}
