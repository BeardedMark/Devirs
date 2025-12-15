<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use League\CommonMark\CommonMarkConverter;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\Extension\TaskList\TaskListExtension;
use League\CommonMark\MarkdownConverter;
use Illuminate\Http\Request;

class MarkdownController extends Controller
{
    protected string $basePath;

    public function __construct()
    {
        $this->basePath = storage_path('app/markdown/content');
    }

    public function index(Request $request)
    {
        $path = $request->get('path');
        $fullPath = $path ? $this->basePath . '/' . $path : null;

        $tree = $this->buildTree($this->basePath);

        $content = null;
        if ($fullPath && File::exists($fullPath) && File::isFile($fullPath)) {
            $converter = new CommonMarkConverter();

        $markdown = File::get($fullPath);

        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension());
        $environment->addExtension(new TableExtension());
        $environment->addExtension(new TaskListExtension());

        $converter = new MarkdownConverter($environment);
        $html = $converter->convert($markdown);
            $content = $converter->convert(File::get($fullPath))->getContent();
        }

        return view('markdown.index', [
            'tree'    => $tree,
            'current' => $path,
            'content' => $content,
        ]);
    }

    private function buildTree(string $dir, string $relative = ''): array
    {
        $result = [];

        foreach (File::directories($dir) as $subdir) {
            $name = basename($subdir);
            $result[] = [
                'type' => 'dir',
                'name' => $name,
                'path' => ltrim($relative . '/' . $name, '/'),
                'children' => $this->buildTree($subdir, ltrim($relative . '/' . $name, '/')),
            ];
        }

        foreach (File::files($dir) as $file) {
            if ($file->getExtension() === 'md') {
                $result[] = [
                    'type' => 'file',
                    'name' => $file->getFilename(),
                    'path' => ltrim($relative . '/' . $file->getFilename(), '/'),
                ];
            }
        }

        return $result;
    }
}
