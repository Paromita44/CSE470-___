<?php

namespace App\Services;

use OpenAI;
use Throwable;

class AiNlpService
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    public function analyze(string $description, ?string $location = null, ?string $time = null): array
    {
        $prompt = $this->buildPrompt($description, $location, $time);

        try {
            $res = $this->client->chat()->create([
                'model' => 'gpt-4o-mini',
                'temperature' => 0,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a strict JSON API. Return minified JSON only.'],
                    ['role' => 'user',   'content' => $prompt],
                ],
            ]);

            $content = $res->choices[0]->message->content ?? '{}';
            $data = json_decode($content, true);
        } catch (Throwable $e) {
            // Fallback defaults if API fails
            $data = null;
        }

        if (!is_array($data)) {
            $data = [
                'category'  => 'other',
                'severity'  => 2,
                'sentiment' => -0.2,
                'keywords'  => [],
            ];
        }

        // sanitize / coerce
        return [
            'category'  => (string)($data['category'] ?? 'other'),
            'severity'  => (int)($data['severity'] ?? 2),
            'sentiment' => (float)($data['sentiment'] ?? -0.2),
            'keywords'  => is_array($data['keywords'] ?? null) ? $data['keywords'] : [],
        ];
    }

    private function buildPrompt(string $description, ?string $location, ?string $time): string
    {
        // Light privacy redaction
        $text = preg_replace('/[\w\.-]+@[\w\.-]+/','[REDACTED_EMAIL]', $description);
        $text = preg_replace('/\+?\d[\d\s\-]{6,}/', '[REDACTED_PHONE]', $text);

        return implode("\n", [
            "Classify this safety incident and extract fields.",
            "Return JSON ONLY with keys:",
            "category (harassment|stalking|violence|threats|other),",
            "severity (1..5),",
            "sentiment (-1..1),",
            "keywords (array of short phrases).",
            "",
            "Text: \"$text\"",
            $location ? "Location: $location" : "",
            $time ? "Time: $time" : "",
            "",
            "If unsure, use {\"category\":\"other\",\"severity\":2,\"sentiment\":-0.2,\"keywords\":[]}",
        ]);
    }
}