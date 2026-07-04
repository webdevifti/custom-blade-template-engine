<?php

namespace FireBlade;

use FireBlade\AST\IfNode;
use FireBlade\AST\RootNode;

class Parser
{
    /**
     * @var Token[]
     */
    private array $tokens = [];
    private int $position = 0;

    public function parse(array $tokens): RootNode
    {
        $this->tokens = $tokens;
        $this->position = 0;
        $root = new RootNode();

        while ($this->current()->type !== Token::EOF) {
            $root->add($this->parseNode());
        }
        return $root;
    }

    private function parseNode()
    {
        $token = $this->current();
        switch ($token->type) {
            case Token::TEXT:
                return $this->parseText();
            case Token::ECHO:
                return $this->parseEcho();
            case Token::RAW_ECHO:
                return $this->parseRawEcho();
            case Token::DIRECTIVE:
                return $this->parseDirective();
            default:
                throw new \Exception("Unexpected token {$token->type}");
        }
    }

    private function current(): Token
    {
        return $this->tokens[$this->position];
    }

    private function peek(int $offset = 1): Token
    {
        return $this->tokens[$this->position + $offset];
    }

    private function advance(): void
    {
        $this->position++;
    }

    private function parseText()
    {
        $node = new \FireBlade\AST\TextNode($this->current()->value);
        $this->advance();
        return $node;
    }

    public function parseEcho()
    {
        $node = new \FireBlade\AST\EchoNode($this->current()->value);
        $this->advance();
        return $node;
    }
    public function parseRawEcho()
    {
        $node = new \FireBlade\AST\RawEchoNode($this->current()->value);
        $this->advance();
        return $node;
    }

    public function parseDirective(): IfNode
    {
        $name = $this->current()->value;
        return match ($name) {
            'if' => $this->parseIf(),
            default => throw new \RuntimeException("Unknown directive {$name}"),
        };
    }

    private function parseIf(): IfNode
    {
        // consume "if"
        $this->advance();
        $condition = $this->expect(Token::EXPRESSION)->value;
        $node = new IfNode($condition);
        while (true) {
            $token = $this->current();
            if ($token->type === Token::DIRECTIVE && $token->value === 'endif') {
                $this->advance();
                break;
            }
            if (
                $this->current()->type === Token::EOF
            ) {
                throw new \RuntimeException(
                    "@if without matching @endif"
                );
            }

            $node->add($this->parseNode());
        }
        return $node;
    }


    private function expect(string $type): Token
    {
        $token = $this->current();

        if ($token->type != $type) {
            throw new \RuntimeException("Expected {$type}, got {$token->type}");
        }
        $this->advance();
        return $token;
    }
}
