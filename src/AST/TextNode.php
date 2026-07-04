<?php

namespace FireBlade\AST;

class TextNode extends Node
{
    public function __construct(
        public string $text
    ) {}
}
