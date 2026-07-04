<?php

namespace FireBlade;

class RenderResult
{
    public function __construct(
        public string $output,
        public ?string $layout = null
    ) {}
}
