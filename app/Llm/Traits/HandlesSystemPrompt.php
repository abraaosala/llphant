<?php

namespace app\Llm\Traits;

trait HandlesSystemPrompt
{
    protected array $config;

    private function buildMessages(string $prompt): array
    {
        $messages = [];

        $content = $this->config['system_prompt_content'] ?? null;
        if ($content) {
            $messages[] = ['role' => 'system', 'content' => $content];
        }

        $messages[] = ['role' => 'user', 'content' => $prompt];

        return $messages;
    }
}
