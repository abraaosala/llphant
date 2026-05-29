<?php

namespace app\Http\Controllers;

use app\Llm\LlmService;
use Illuminate\Http\Request;

class LLMController extends Controller
{
    public function __construct(
        protected LLMService $llm
    ) {}

    public function chat()
    {
        return view('welcome');
    }

    public function send(Request $request)
    {
        $prompt = $request->json()->get('prompt') ?? $request->input('prompt', '');
        if (empty(trim($prompt))) {
            return response()->json(['error' => 'Prompt is required'], 400);
        }

        try {
            $response = $this->llm->ask($prompt);
            return response()->json([
                'response' => $response,
                'prompt' => $prompt,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
