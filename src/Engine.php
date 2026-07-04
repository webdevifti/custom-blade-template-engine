<?php

namespace FireBlade;

use FireBlade\Compiler\ASTCompiler;

class Engine
{
    private ViewFinder $finder;
    private Renderer $renderer;
    private Cache $cache;
    private Lexer $lexer;
    private Parser $parser;
    private ASTCompiler $astCompiler;
    private ViewEnvironment $environment;

    public function __construct(string $viewPath = 'views')
    {
        $this->finder = new ViewFinder($viewPath);
        $this->environment = new ViewEnvironment();
        $this->renderer = new Renderer($this->environment);
        $this->cache = new Cache();
        $this->lexer = new Lexer();
        $this->parser = new Parser();
        $this->astCompiler = new ASTCompiler();
    }

    private function shouldCompile(View $view, string $compiled): bool
    {
        if (!file_exists($compiled)) {
            return true;
        }
        return filemtime($view->getPath()) > filemtime($compiled);
    }

    private function compile(View $view, string $compiledFile): void
    {
        $content = file_get_contents($view->getPath());
        $tokens = $this->lexer->tokenize($content);
        $ast = $this->parser->parse($tokens);

        $compiled = $this->astCompiler->compile($ast);
        file_put_contents($compiledFile, $compiled);
    }

    public function render(string $view, array $data = []): string
    {
        $view = $this->finder->find($view);
        $compiled = $this->cache->path($view);

        if ($this->shouldCompile($view, $compiled)) {
            $this->compile($view, $compiled);
        }
        $result = $this->renderer->render(
            $compiled,
            $data
        );

        if ($result->layout !== null) {

            $layout = $result->layout;

            $this->renderer
                ->environment()
                ->clearLayout();

            return $this->render(
                $layout,
                $data
            );
        }

        return $result->output;
    }
}
