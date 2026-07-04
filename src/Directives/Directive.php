<?php


namespace FireBlase\Directives;

use FireBlade\AST\Node;
use FireBlade\Parser;

interface Directive
{
    public function parse(Parser $parser): Node;
}
