<?php

namespace FireBlade;

class Lexer
{

    private string $source = '';
    private int $position = 0;

    /**
     * Queue of tokens generated from a single lexing operation
     * 
     * @var Token[]
     */
    private array $pending = [];

    /**
     * @return Token[]
     */

    public function tokenize(string $source): array
    {
        $this->source = $source;
        $this->position = 0;
        $this->pending = [];
        $tokens = [];
        while (!$this->isEnd() || !empty($this->pending)) {
            if (!empty($this->pending)) {
                $tokens[] = array_shift($this->pending);
                continue;
            }

            $tokens[] = $this->nextToken();
        }
        $tokens[] = new Token(Token::EOF, '');
        return $tokens;
    }

    private function current(): ?string
    {
        return $this->source[$this->position] ?? null;
    }

    public function peek(int $offset = 1): ?string
    {
        return $this->source[$this->position + $offset] ?? null;
    }

    public function advance(int $steps = 1): void
    {
        $this->position += $steps;
    }

    public function isEnd(): bool
    {
        return $this->position >= strlen($this->source);
    }

    public function nextToken(): Token
    {
        // {!! !!}
        if ($this->current() === '{' && $this->peek() === '!' && $this->peek(2) === '!') {
            return $this->readRawEcho();
        }
        // {{ }}
        if ($this->current() === '{' && $this->peek() === '{') {
            return $this->readEcho();
        }

        // @directive
        if ($this->current() === '@') {
            return $this->readDirective();
        }
        return $this->readText();
    }

    private function readText(): Token
    {
        $text = '';
        while (!$this->isEnd()) {
            if ($this->current() === '{' && $this->peek() === '{' || ($this->current() === '{' && $this->peek() === '!' && $this->peek(2) === '!') || $this->current() === '@') {
                break;
            }

            $text .= $this->current();
            $this->advance();
        }
        return new Token(Token::TEXT, $text);
    }

    private function readEcho(): Token
    {
        $this->advance(2);
        $value = '';

        while (!$this->isEnd()) {
            if ($this->current() === '}' && $this->peek() === '}') {
                break;
            }
            $value .= $this->current();
            $this->advance();
        }
        $this->advance(2);
        return new Token(Token::ECHO, trim($value));
    }

    private function readRawEcho(): Token
    {
        $this->advance(3);
        $value = '';

        while (!$this->isEnd()) {
            if ($this->current() === '!' && $this->peek() === '!' && $this->peek(2) === '}') {
                break;
            }

            $value .= $this->current();
            $this->advance();
        }
        $this->advance(3);
        return new Token(Token::RAW_ECHO, trim($value));
    }

    private function readDirective(): Token
    {
        $this->advance();
        $name = '';

        while (!$this->isEnd()) {
            $char = $this->current();
            if (!ctype_alpha($char) && $char != '_') {
                break;
            }

            $name .= $char;
            $this->advance();
        }

        $directive = new Token(Token::DIRECTIVE, $name);
        if ($this->current() === '(') {
            $expression = $this->readExpression();
            $this->pending[] = new Token(Token::EXPRESSION, $expression);
        }

        return $directive;
    }


    private function readExpression(): string
    {
        $depth = 0;

        $expression = '';

        while (!$this->isEnd()) {
            $char = $this->current();

            if ($char === '(') {
                $depth++;
                if ($depth > 1) {
                    $expression .= $char;
                }

                $this->advance();
                continue;
            }

            if ($char === ')') {
                $depth--;

                if ($depth == 0) {
                    $this->advance();
                    break;
                }

                $expression .= $char;
                $this->advance();
                continue;
            }
            $expression .= $char;
            $this->advance();
        }
        return trim($expression);
    }
}
