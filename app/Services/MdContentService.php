<?php

namespace App\Services;

class JsonContentService
{
    public static function render($jsonPath)
    {
        $jsonFile = resource_path('data/content/' . $jsonPath . '.json');

        if (!file_exists($jsonFile)) {
            abort(404, "JSON файл содержимого не найден");
        }

        $jsonContent = json_decode(file_get_contents($jsonFile), true);

        if (!$jsonContent) {
            abort(500, "Неверный JSON файл содержимого");
        }

        return view('pages.json-content', $jsonContent);
    }
}
