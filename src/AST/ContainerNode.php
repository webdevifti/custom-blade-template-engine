<?php

namespace FireBlade\AST;

abstract class ContainerNode extends Node
{
    /**
     * @var Node[]
     */
    protected array $children = [];

    public function add(Node $node): void
    {
        $this->children[] = $node;
    }

    /**
     * @return Node[]
     */
    public function children(): array
    {
        return $this->children;
    }
}
