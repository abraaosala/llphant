<?php

namespace app\Llm;

use app\Llm\Contracts\LlmDriver;
use app\Llm\Drivers\AnthropicDriver;
use app\Llm\Drivers\OllamaDriver;
use app\Llm\Drivers\OpenAIDriver;
use app\Llm\Drivers\ZenDriver;
use GuzzleHttp\Client;
use Psr\Http\Client\ClientInterface;

class LlmFactory
{
    private static array $map = [
        'zen'       => ZenDriver::class,
        'openai'    => OpenAIDriver::class,
        'ollama'    => OllamaDriver::class,
        'anthropic' => AnthropicDriver::class,
    ];

    public static function register(string $name, string $class): void
    {
        self::$map[$name] = $class;
    }

    public static function make(?string $driver = null): LlmDriver
    {
        $driver ??= config('services.llm.default');

        $class = self::$map[$driver] ?? null;

        if (!$class) {
            throw new \InvalidArgumentException("Driver '$driver' não encontrado.");
        }

        $config = config('services.llm.drivers.' . $driver);
        $config['system_prompt_content'] = config('services.llm.system_prompt_content');

        $http = self::createClient($driver, $config);

        return new $class($http, $config);
    }

    private static function createClient(string $driver, array $config): ClientInterface
    {
        $options = match ($driver) {
            'zen' => [
                'base_uri' => rtrim($config['base_url'], '/') . '/',
                'headers'  => [
                    'Authorization' => 'Bearer ' . $config['api_key'],
                    'Content-Type'  => 'application/json',
                ],
            ],
            'openai' => [
                'base_uri' => 'https://api.openai.com/v1/',
                'headers'  => [
                    'Authorization' => 'Bearer ' . $config['api_key'],
                    'Content-Type'  => 'application/json',
                ],
            ],
            'ollama' => [
                'base_uri' => rtrim($config['base_url'], '/') . '/v1/',
                'headers'  => [
                    'Content-Type' => 'application/json',
                ],
            ],
            'anthropic' => [
                'base_uri' => 'https://api.anthropic.com/v1/',
                'headers'  => [
                    'x-api-key'         => $config['api_key'],
                    'anthropic-version' => $config['api_version'] ?? '2023-06-01',
                    'Content-Type'      => 'application/json',
                ],
            ],
            default => throw new \InvalidArgumentException("Driver '$driver' sem configuração HTTP."),
        };

        return new Client($options);
    }
}
