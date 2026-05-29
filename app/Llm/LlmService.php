<?php

namespace app\Llm;

use app\Llm\Contracts\LlmDriver;

class LlmService
{
    private LlmDriver $driver;

    public function __construct(?LlmDriver $driver = null)
    {
        $this->driver = $driver ?? LlmFactory::make();
    }

    public function ask(string $prompt): string
    {
        return $this->driver->ask($prompt);
    }
}
