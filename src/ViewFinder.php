<?php

namespace FireBlade;

use RuntimeException;

class ViewFinder
{
    private string $viewPath;

    public function __construct(string $viewPath)
    {
        $this->viewPath = rtrim($viewPath, '/');
    }

    public function find(string $name): View
    {
        $path =  $this->viewPath . '/' . str_replace('.', '/', $name) . '.blade.php';
        $view = new View($path);
        if (!$view->exists()) {
            throw new RuntimeException("View [$name] not found.");
        }
        return $view;
    }
}
