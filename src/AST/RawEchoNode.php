<?php

namespace FireBlade\AST;

class RawEchoNode extends Node
{
    public function __construct(
        public string $expression
    ) {}
}
