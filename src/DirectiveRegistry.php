<?php

namespace FireBlade;

use FireBlase\Directives\Directive;

class DirectiveRegistry
{
    /**
     * @var array<string, Directive>
     */
    private $directives = [];

    public function register(string $name, Directive $directive): void
    {
        $this->directives[$name] = $directive;
    }

    public function get(string $name): ?Directive
    {
        return $this->directives[$name] ?? null;
    }
}
