<?php

namespace App\Services\Chatbot;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiClient
{
    private string $apiKey;
    private string $chatModel;
    private string $embeddingModel;

    public function __construct()
    {
        $this->apiKey = (string) env('GEMINI_API_KEY', '');
        $this->chatModel = (string) env('GEMINI_MODEL', 'gemini-3.5-flash-lite');
        $this->embeddingModel = (string) env('GEMINI_EMBEDDING_MODEL', 'gemini-embedding-001');
    }

    public function isConfigured(): bool
    {
        return trim($this->apiKey) !== '' && $this->apiKey !== 'your_gemini_api_key';
    }

    public function generate(string $prompt): string
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            urlencode($this->chatModel)
        );

        $response = $this->postWithRetry($url, [
            'contents' => [
                ['parts' => [['text' => $prompt]]],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 2048,
                'temperature' => 0.45,
            ],
        ], 'generate');

        $parts = data_get($response->json(), 'candidates.0.content.parts', []);
        if (!is_array($parts)) {
            return '';
        }

        $chunks = [];
        foreach ($parts as $part) {
            if (!is_array($part) || !empty($part['thought'])) {
                continue;
            }
            if (isset($part['text']) && is_string($part['text'])) {
                $chunks[] = $part['text'];
            }
        }

        return trim(implode('', $chunks));
    }

    /**
     * @return float[]
     */
    public function embed(string $text): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:embedContent',
            urlencode($this->embeddingModel)
        );

        $response = $this->postWithRetry($url, [
            'model' => 'models/' . $this->embeddingModel,
            'content' => [
                'parts' => [['text' => $text]],
            ],
        ], 'embed');

        $values = data_get($response->json(), 'embedding.values', []);
        return is_array($values) ? array_map('floatval', $values) : [];
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function postWithRetry(string $url, array $payload, string $operation): \Illuminate\Http\Client\Response
    {
        $maxAttempts = 3;
        $lastStatus = 0;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $response = Http::timeout(35)
                    ->withHeaders(['x-goog-api-key' => $this->apiKey])
                    ->post($url, $payload);

                if ($response->successful()) {
                    return $response;
                }

                $lastStatus = $response->status();
                if (!in_array($lastStatus, [429, 500, 502, 503, 504], true) || $attempt === $maxAttempts) {
                    throw new RuntimeException(sprintf('Gemini %s failed (HTTP %d).', $operation, $lastStatus));
                }
            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                if ($attempt === $maxAttempts) {
                    throw new RuntimeException(sprintf('Gemini %s connection failed.', $operation), 0, $e);
                }
            }

            usleep($attempt * 450000);
        }

        throw new RuntimeException(sprintf('Gemini %s failed (HTTP %d).', $operation, $lastStatus));
    }
}
