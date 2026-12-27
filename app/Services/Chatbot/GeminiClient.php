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

        $response = Http::timeout(30)
            ->withHeaders(['x-goog-api-key' => $this->apiKey])
            ->post($url, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
            ]);

        if (!$response->successful()) {
            throw new RuntimeException(sprintf('Gemini generate failed (HTTP %d).', $response->status()));
        }

        return trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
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

        $response = Http::timeout(30)
            ->withHeaders(['x-goog-api-key' => $this->apiKey])
            ->post($url, [
                'model' => 'models/' . $this->embeddingModel,
                'content' => [
                    'parts' => [['text' => $text]],
                ],
            ]);

        if (!$response->successful()) {
            throw new RuntimeException(sprintf('Gemini embed failed (HTTP %d).', $response->status()));
        }

        $values = data_get($response->json(), 'embedding.values', []);
        return is_array($values) ? array_map('floatval', $values) : [];
    }
}
