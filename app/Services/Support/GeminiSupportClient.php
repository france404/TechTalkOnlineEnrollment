<?php

namespace App\Services\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiSupportClient
{
    public function isConfigured(): bool
    {
        return filled(config('services.gemini.api_key'));
    }

    /**
     * @param  list<array{role: string, content: string}>  $history
     */
    public function generate(string $systemPrompt, array $history, string $message): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $model = (string) config('services.gemini.model', 'gemini-2.0-flash');
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'.$model.':generateContent';

        try {
            $response = Http::connectTimeout((int) config('services.gemini.connect_timeout', 3))
                ->timeout((int) config('services.gemini.timeout', 20))
                ->withHeaders([
                    'x-goog-api-key' => (string) config('services.gemini.api_key'),
                ])
                ->acceptJson()
                ->post($url, [
                    'systemInstruction' => [
                        'parts' => [
                            ['text' => $systemPrompt],
                        ],
                    ],
                    'contents' => $this->contents($history, $message),
                    'generationConfig' => [
                        'temperature' => 0.3,
                        'maxOutputTokens' => 512,
                    ],
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Gemini support chat connection failed.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }

        if ($response->failed()) {
            Log::warning('Gemini support chat request failed.', [
                'status' => $response->status(),
            ]);

            return null;
        }

        $text = $this->extractText($response->json());

        if ($text === null) {
            Log::warning('Gemini support chat returned an empty reply.');
        }

        return $text;
    }

    /**
     * @param  list<array{role: string, content: string}>  $history
     * @return list<array{role: string, parts: list<array{text: string}>}>
     */
    private function contents(array $history, string $message): array
    {
        $contents = [];

        foreach ($history as $turn) {
            $role = $turn['role'] === 'assistant' ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [
                    ['text' => $turn['content']],
                ],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $message],
            ],
        ];

        return $contents;
    }

    /**
     * @param  array<string, mixed>|null  $payload
     */
    private function extractText(?array $payload): ?string
    {
        if ($payload === null) {
            return null;
        }

        $parts = $payload['candidates'][0]['content']['parts'] ?? null;

        if (! is_array($parts)) {
            return null;
        }

        $chunks = [];

        foreach ($parts as $part) {
            if (is_array($part) && isset($part['text']) && is_string($part['text'])) {
                $chunks[] = $part['text'];
            }
        }

        $text = trim(implode("\n", $chunks));

        return $text === '' ? null : $text;
    }
}
