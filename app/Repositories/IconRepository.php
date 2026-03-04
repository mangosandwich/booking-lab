<?php
namespace App\Repositories;

class IconRepository
{
    public function getIcons()
    {
        $iconFile = public_path('icons.json');
        $icons = [];

        if (file_exists($iconFile)) {
            $json = json_decode(file_get_contents($iconFile), true);
            foreach ($json as $key => $value) {
                $icons[$key] = "bi bi-" .$key;
            }
        }

        return $icons;
    }
}
