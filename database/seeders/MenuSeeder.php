<?php

namespace Database\Seeders;

use App\Models\Configuration\Menu;
use App\Traits\HasMenuPermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;


class MenuSeeder extends Seeder
{
    use HasMenuPermission;

    public function run(): void
    {
        Cache::forget('menus');


        // Kosongkan table menu dan table terkait jika perlu
        // Pastikan mematikan foreign key check jika ada relasi yang ketat
        Schema::disableForeignKeyConstraints();
        Menu::truncate();
        // Jika ingin hapus permission terkait menu juga:
        // \DB::table('permissions')->delete();
        Schema::enableForeignKeyConstraints();
        //Config
        $mm = Menu::firstOrCreate(['url' => 'configuration'], [
            'name' => 'Configuration',
            'category' => 'MANAGEMENT',
            'icon' => 'cog',
        ]);
        $this->attachMenuPermission($mm, ['read'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Menu',
            'url' => $mm->url . '/menu',
            'category' => $mm->category,
            'icon' => 'layout-list',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete', 'sort'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Roles',
            'url' => $mm->url . '/roles',
            'category' => $mm->category,
            'icon' => 'shield',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Permission',
            'url' => $mm->url . '/permissions',
            'category' => $mm->category,
            'icon' => 'key',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Access Role',
            'url' => $mm->url . '/access-role',
            'category' => $mm->category,
            'icon' => 'shield-check',
        ]);
        $this->attachMenuPermission($sm, ['read', 'update'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Access User',
            'url' => $mm->url . '/access-user',
            'category' => $mm->category,
            'icon' => 'user-check',
        ]);
        $this->attachMenuPermission($sm, ['read', 'update'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Users',
            'url' => $mm->url . '/users',
            'category' => $mm->category,
            'icon' => 'users',
        ]);
        $this->attachMenuPermission($sm, null, ['administrator']);

        $mm = Menu::firstOrCreate(['url' => 'referencies'], [
            'name' => 'Referencies',
            'category' => 'DATA',
            'icon' => 'book-open',
        ]);
        $this->attachMenuPermission($mm, null, ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Students',
            'url' => $mm->url . '/students',
            'category' => $mm->category,
            'icon' => 'users-round',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Laboratories',
            'url' => $mm->url . '/laboratories',
            'category' => $mm->category,
            'icon' => 'notebook-pen',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $mm = Menu::firstOrCreate(['url' => 'settings'], [
            'name' => 'Settings',
            'category' => 'Settings',
            'icon' => 'calendar-cog',
        ]);
        $this->attachMenuPermission($mm, null, ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Schedules',
            'url' => $mm->url . '/schedules',
            'category' => $mm->category,
            'icon' => 'notebook-pen',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $mm = Menu::firstOrCreate(['url' => 'booking-labs'], [
            'name' => 'Booking Lab',
            'category' => 'PROCESS',
            'icon' => 'calendar-plus',
        ]);
        $this->attachMenuPermission($mm, null, ['administrator']);

        $sm = $mm->subMenus()->create([
            'name' => 'Manage Bookings',
            'url' => $mm->url . '/manage-bookings',
            'category' => $mm->category,
            'icon' => 'notebook-pen',
        ]);
        $this->attachMenuPermission($sm, ['read', 'create', 'update', 'delete'], ['administrator']);

        $mm = Menu::firstOrCreate(['url' => 'booking-labs/student'], [
            'name' => 'Booking Lab',
            'category' => 'PROCESS',
            'icon' => 'calendar-plus',
        ]);
        $this->attachMenuPermission($mm, null, ['student']);
    }
}
