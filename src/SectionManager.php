<?php

namespace FireBlade;

class SectionManager
{
    private array $sections = [];
    private array $stack = [];

    public function start(string $name): void
    {
        $this->stack[] = $name;
        ob_start();
    }

    public function stop(): void
    {
        $content = ob_get_clean();

        $name = array_pop($this->stack);
        $this->sections[$name] = $content;
    }

    public function yield(string $name): string
    {
        return $this->sections[$name] ?? '';
    }
    public function clear(): void
    {
        $this->sections = [];

        $this->stack = [];
    }
}
