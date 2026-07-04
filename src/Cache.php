<?php


namespace FireBlade;

class Cache
{
    private string $cachePath;

    public function __construct(string $cachePath = 'cache')
    {
        $this->cachePath = rtrim($cachePath, '/');
        if (!is_dir($this->cachePath)) {
            mkdir($this->cachePath, 0777, true);
        }
    }

    public function path(View $view): string
    {
        return $this->cachePath . '/' . md5($view->getPath()) . '.php';
    }
}
