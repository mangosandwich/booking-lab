<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GenogramController extends Controller
{
    public function index()
    {
        $path = resource_path('data/genogram.json');
        if (File::exists($path)) {
            $json = File::get($path);
            $data = json_decode($json, true);
        } else {
            $data = [
                ["key" => 1, "n" => "John", "s" => "M", "a" => ["A"], "loc" => "0 0"],
                ["key" => 2, "n" => "Jane", "s" => "F", "a" => ["B"], "loc" => "120 0", "ux" => 1],
                ["key" => 3, "n" => "Child", "s" => "M", "m" => 2, "f" => 1, "loc" => "60 120"]
            ];
        }

        // Kirim data ke view (Blade)
        return view('pages.genograms.index', [
            'genodata' => $data
        ]);
    }
}
