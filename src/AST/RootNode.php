<?php

namespace FireBlade\AST;

class RootNode extends ContainerNode
{
    /**
     * @var Node[]
     */
    public array $children = [];

    public function add(Node $node): void
    {
        $this->children[] = $node;
    }
}
