<?php

namespace FireBlade\Compiler;

use FireBlade\AST\Node;

class ASTCompiler
{
    public function compile(Node $node): string
    {
        return match (true) {
            $node instanceof \FireBlade\AST\RootNode => $this->compileRoot($node),
            $node instanceof \FireBlade\AST\TextNode => $this->compileText($node),
            $node instanceof \FireBlade\AST\EchoNode => $this->compileEcho($node),
            $node instanceof \FireBlade\AST\RawEchoNode => $this->compileRawEcho($node),
            $node instanceof \FireBlade\AST\IfNode => $this->compileIf($node),
            default
            => throw new \RuntimeException(
                "Unknown node: " . get_class($node)
            ),
        };
    }
    private function compileRoot(
        \FireBlade\AST\RootNode $node
    ): string {

        $php = '';

        foreach ($node->children() as $child) {

            $php .= $this->compile($child);
        }

        return $php;
    }
    private function compileText(
        \FireBlade\AST\TextNode $node
    ): string {

        return $node->text;
    }
    private function compileEcho(
        \FireBlade\AST\EchoNode $node
    ): string {

        return sprintf(
            '<?= htmlspecialchars(%s, ENT_QUOTES, "UTF-8") ?>',
            $node->expression
        );
    }
    private function compileRawEcho(
        \FireBlade\AST\RawEchoNode $node
    ): string {

        return sprintf(
            '<?= %s ?>',
            $node->expression
        );
    }
    private function compileIf(
        \FireBlade\AST\IfNode $node
    ): string {

        $php = sprintf(
            "<?php if (%s): ?>",
            $node->condition
        );

        foreach ($node->children() as $child) {

            $php .= $this->compile($child);
        }

        $php .= "<?php endif; ?>";

        return $php;
    }
}
