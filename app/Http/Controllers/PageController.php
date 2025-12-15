<?php

namespace App\Http\Controllers;
use App\Services\JsonContentService;

class PageController extends Controller
{

    public function show($jsonFilePath)
    {
        $path = "pages/" . $jsonFilePath;
        return JsonContentService::render($path);
    }

    public function main()
    {
        return JsonContentService::render('pages/main');
    }

    public function about()
    {
        return JsonContentService::render('pages/about');
    }

    public function contacts()
    {
        return JsonContentService::render('pages/contacts');
    }
}
