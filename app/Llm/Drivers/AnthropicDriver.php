<?php

namespace app\Llm\Drivers;

use app\Llm\Contracts\LlmDriver;
use app\Llm\Exceptions\LlmException;
use Psr\Http\Client\ClientInterface;

class AnthropicDriver implements LlmDriver
{
    private ClientInterface $http;
    private array $config;

    public function __construct(ClientInterface $http, array $config)
    {
        $this->http = $http;
        $this->config = $config;
    }

    public function ask(string $prompt): string
    {
        $payload = [
            'model'      => $this->config['model'],
            'messages'   => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'max_tokens' => 2048,
        ];

        $system = $this->loadSystemPrompt();
        if ($system !== null) {
            $payload['system'] = $system;
        }

        $response = $this->http->post('messages', [
            'json' => $payload,
        ]);

        $body = json_decode($response->getBody(), true);

        return $body['content'][0]['text']
            ?? throw new LlmException('Resposta vazia da API');
    }

    private function loadSystemPrompt(): ?string
    {
        return $this->config['system_prompt_content'] ?? null;
    }
}
