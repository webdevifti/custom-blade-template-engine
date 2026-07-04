<?php

namespace FireBlade\AST;

class IfNode extends ContainerNode
{
    public function __construct(public string $condition) {}
}
