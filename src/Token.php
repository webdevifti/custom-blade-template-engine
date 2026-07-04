<?php

namespace FireBlade;

class Token
{
    public const TEXT = 'TEXT';
    public const ECHO = 'ECHO';
    public const RAW_ECHO = 'RAW_ECHO';
    public const DIRECTIVE = 'DIRECTIVE';
    public const EOF = 'EOF';
    public const EXPRESSION = 'EXPRESSION';

    public function __construct(
        public string $type,
        public string $value,
    ) {}
}
