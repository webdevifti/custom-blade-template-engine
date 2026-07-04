<?php

namespace FireBlade;

class View
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    public function exists(): bool
    {
        return file_exists($this->path);
    }

    public function getPath(): string
    {
        return $this->path;
    }
}
