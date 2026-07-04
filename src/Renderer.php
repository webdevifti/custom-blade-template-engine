<?php

namespace FireBlade;

class Renderer
{
    public function __construct(
        private ViewEnvironment $environment
    ) {}


    public function render(
        string $compiledFile,
        array $data = []
    ): RenderResult {

        ob_start();

        extract($data, EXTR_SKIP);

        $__fb = $this->environment;

        include $compiledFile;

        $output = ob_get_clean();

        return new RenderResult(
            $output,
            $this->environment->layout()
        );
    }

    public function environment(): ViewEnvironment
    {
        return $this->environment;
    }
}
