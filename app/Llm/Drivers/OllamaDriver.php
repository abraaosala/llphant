<?php

namespace app\Llm\Drivers;

use app\Llm\Contracts\LlmDriver;
use app\Llm\Exceptions\LlmException;
use app\Llm\Traits\HandlesSystemPrompt;
use Psr\Http\Client\ClientInterface;

class OllamaDriver implements LlmDriver
{
    use HandlesSystemPrompt;

    private ClientInterface $http;
    protected array $config;

    public function __construct(ClientInterface $http, array $config)
    {
        $this->http = $http;
        $this->config = $config;
    }

    public function ask(string $prompt): string
    {
        $messages = $this->buildMessages($prompt);

        $response = $this->http->post('chat/completions', [
            'json' => [
                'model'    => $this->config['model'],
                'messages' => $messages,
                'stream'   => false,
            ],
        ]);

        $body = json_decode($response->getBody(), true);

        return $body['choices'][0]['message']['content']
            ?? throw new LlmException('Resposta vazia da API');
    }
}
