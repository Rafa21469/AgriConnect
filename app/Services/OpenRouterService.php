<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenRouterService
{
    protected ?string $apiKey;

    protected string $model;

    protected string $baseUrl = 'https://openrouter.ai/api/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.api_key');
        $this->model = config('services.openrouter.model');
    }

    public function ask(string $prompt, int $maxTokens = 1000, ?string $systemContext = null): string
    {
        if (blank($this->apiKey)) {
            throw new RuntimeException('OpenRouter API key belum dikonfigurasi.');
        }

        set_time_limit(75);

        $messages = [];

        if (filled($systemContext)) {
            $messages[] = ['role' => 'system', 'content' => $systemContext];
        }

        $messages[] = ['role' => 'user', 'content' => $prompt];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url'),
            'X-Title' => config('app.name'),
        ])->timeout(60)->post($this->baseUrl, [
            'model' => $this->model,
            'max_tokens' => $maxTokens,
            'messages' => $messages,
        ]);

        if ($response->failed()) {
            throw new RuntimeException('OpenRouter API error: ' . $response->body());
        }

        return $response->json('choices.0.message.content') ?? '';
    }
}
