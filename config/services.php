<?php

return [
    'google_api_client_id'     => env('GOOGLE_API_CLIENT_ID'),
    'google_api_client_secret' => env('GOOGLE_API_CLIENT_SECRET'),
    'google_api_redirect_uri'  => env('GOOGLE_API_REDIRECT_URI'),

    'llm' => [
        'default'            => env('LLM_DRIVER', 'zen'),
        'system_prompt_path' => basePath('storage/prompts/agente.md'),

        'drivers' => [
            'zen' => [
                'api_key'  => env('OPENAI_API_KEY'),
                'base_url' => env('OPENAI_BASE_URL', 'https://opencode.ai/zen/v1'),
                'model'    => 'big-pickle',
            ],
            'openai' => [
                'api_key' => env('OPENAI_API_KEY'),
                'model'   => 'gpt-4o-mini',
            ],
            'ollama' => [
                'base_url' => env('OLLAMA_BASE_URL', 'http://localhost:11434'),
                'model'    => 'llama3',
            ],
            'anthropic' => [
                'api_key' => env('ANTHROPIC_API_KEY'),
                'model'   => 'claude-sonnet-4-20250514',
            ],
        ],
    ],
];