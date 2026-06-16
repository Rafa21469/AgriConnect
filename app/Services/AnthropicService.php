<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AnthropicService
{
    protected ?string $apiKey;

    protected string $baseUrl = 'https://api.anthropic.com/v1/messages';

    protected string $model = 'claude-sonnet-4-6';

    public function __construct()
    {
        $this->apiKey = config('services.anthropic.api_key');
    }

    public function ask(string $prompt, int $maxTokens = 1000): string
    {
        if (blank($this->apiKey)) {
            throw new RuntimeException('Anthropic API key belum dikonfigurasi.');
        }

        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->post($this->baseUrl, [
            'model' => $this->model,
            'max_tokens' => $maxTokens,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Anthropic API error: ' . $response->body());
        }

        return $response->json('content.0.text') ?? '';
    }
}
