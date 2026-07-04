<?php

namespace FireBlade\AST;

class EchoNode extends Node
{
    public function __construct(
        public string $expression
    ) {}
}
