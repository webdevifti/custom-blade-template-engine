<?php

namespace FireBlade;


class ViewEnvironment
{
    private SectionManager $sections;
    private ?string $layout = null;
    private array $shared = [];

    public function __construct()
    {
        $this->sections = new SectionManager();
    }

    public function sections(): SectionManager
    {
        return $this->sections;
    }

    public function extend(string $layout): void
    {
        $this->layout = $layout;
    }
    public function layout(): ?string
    {
        return $this->layout;
    }

    public function clearLayout(): void
    {
        $this->layout = null;
    }
    public function share(string $key, mixed $value): void
    {
        $this->shared[$key] = $value;
    }

    public function shared(): array
    {
        return $this->shared;
    }
}
