<?php

namespace app\Llm\Contracts;

interface LlmDriver
{
    public function ask(string $prompt): string;
}
