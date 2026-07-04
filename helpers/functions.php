<?php
function dumpAst($node, $indent = 0)
{
    echo str_repeat('   ', $indent);
    echo get_class($node);

    echo PHP_EOL;

    foreach (get_object_vars($node) as $value) {
        if (is_array($value)) {
            foreach ($value as $child) {
                dumpAst($child, $indent + 1);
            }
        }
    }
}
