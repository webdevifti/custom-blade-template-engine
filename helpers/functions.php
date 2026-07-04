<?php

use FireBlade\Engine;

if (!function_exists('fireblade_engine')) {
    function fireblade_engine(?Engine $engine = null): ?Engine
    {
        static $instance = null;
        if ($engine !== null) {
            $instance = $engine;
        }

        return $instance;
    }
}

if (!function_exists('fireblade_include')) {
    function fireblade_include(string $view, array $data = [])
    {
        $engine = fireblade_engine();
        if (!$engine) {
            throw new RuntimeException(
                'Fireblade engine not initialized'
            );
        }
        return $engine->render($view, $data);
    }
}

function fireblade_context(): \FireBlade\ViewContext
{
    return fireblade_engine()->context();
}


function fireblade_section(string $name, ?string $content = null)
{
    $context = fireblade_context();
    if ($content !== null) {
        $context->setSection($name, $content);
        return;
    }
    return $context->getSection($name);
}

function fireblade_extends(string $layout)
{
    fireblade_context()->setLayout($layout);
}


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
