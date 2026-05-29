<?php

use app\Llm\Contracts\LlmDriver;
use app\Llm\Drivers\ZenDriver;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Client\ClientInterface;

test('driver contract has ask method', function () {
    $reflection = new ReflectionMethod(LlmDriver::class, 'ask');
    expect($reflection->isPublic())->toBeTrue()
        ->and($reflection->getReturnType()->getName())->toBe('string');
});

test('zen driver calls api and returns response', function () {
    $config = [
        'api_key'                => 'test-key',
        'base_url'               => 'https://opencode.ai/zen/v1',
        'model'                  => 'big-pickle',
        'system_prompt_content'  => null,
    ];

    $mock = new MockHandler([
        new Response(200, [], json_encode([
            'choices' => [['message' => ['content' => 'Hello from Zen']]],
        ])),
    ]);

    $handlerStack = HandlerStack::create($mock);
    $http = new Client(['handler' => $handlerStack]);

    $driver = new ZenDriver($http, $config);
    $result = $driver->ask('say hello');

    expect($result)->toBe('Hello from Zen');
});

test('zen driver throws exception on empty response', function () {
    $config = [
        'api_key'                => 'test-key',
        'base_url'               => 'https://opencode.ai/zen/v1',
        'model'                  => 'big-pickle',
        'system_prompt_content'  => null,
    ];

    $mock = new MockHandler([
        new Response(200, [], json_encode([])),
    ]);

    $handlerStack = HandlerStack::create($mock);
    $http = new Client(['handler' => $handlerStack]);

    $driver = new ZenDriver($http, $config);

    $driver->ask('say hello');
})->throws(\app\Llm\Exceptions\LlmException::class);
