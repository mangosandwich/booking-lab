<?php

use App\Repositories\MenuRepository;
use Illuminate\Support\Facades\Cache;

if (!function_exists('responseError')) {
    function responseError(Exception | string $th)
    {
        $message = 'Terjadi kesalahan, silahkan coba lagi';
        if ($th instanceof \Exception) {
            if (config('app.debug')) {
                $message = $th->getMessage();
                $message .= ' on line ' . $th->getLine() . ' in file ' . $th->getFile();
                $data = $th->getTrace();
            }
        }else {
            $message = $th;
        }

        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors ' => $data ?? null,
        ],500);
    }
}

if (!function_exists('responseSuccess')) {
    function responseSuccess($isEdit=false)
    {
        return response()->json([
            'status' => 'success',
            'message' => $isEdit ? 'Data berhasil diubah' : 'Data berhasil ditambahkan',
        ]);
    }
}

if (!function_exists('responseSuccessDelete')) {
    function responseSuccessDelete()
    {
        return response()->json([
            'status' => 'success',
            'message' =>  'Data berhasil dihapus',
        ]);
    }
}

if (!function_exists('menus')) {
    function menus()
    {
        if (!Cache::has('menus')) {
            $menus = (new MenuRepository())->getMenus()->groupBy('category');

            Cache::forever('menus', $menus);
        }else{
            $menus = Cache::get('menus');
        }
        return $menus;
    }
}

if (!function_exists('urlMenu')) {
    function urlMenu()
    {
        if (!Cache::has('urlMenu')) {
            $menus = menus()->flatMap(fn($item)=>$item);
            $urls = [];
            foreach ($menus as $mm) {
                $urls[]= $mm->url;
                foreach ($mm->subMenus as $sm) {
                    $urls[] = $sm->url;
                }
            }
            Cache::forever('urlMenu', $urls);
        }else{
            $urls =Cache::get('urlMenu');
        }
        return $urls;
    }
}

if (!function_exists('user')) {
    function user($id=null)
    {
        if ($id) {
            return request()->user()->{$id};
        }
        return request()->user();
    }
}
