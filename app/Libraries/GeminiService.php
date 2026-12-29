<?php

namespace App\Libraries;

use RuntimeException;

class GeminiService
{
    private const INTERACTIONS_ENDPOINT = 'https://generativelanguage.googleapis.com/v1/interactions';

    /** @var list<string> */
    private const FALLBACK_MODELS = [
        'gemini-helium',
        'gemini-3.5-flash-lite',
        'gemini-4-hydrogen',
        'gemini-3.1-flash-lite',
    ];

    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = trim((string) (env('GEMINI_API_KEY') ?: getenv('GEMINI_API_KEY') ?: ''));
        $this->model  = trim((string) (env('GEMINI_MODEL') ?: getenv('GEMINI_MODEL') ?: 'gemini-helium'));
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Call Gemini Interactions API and return plain text output.
     *
     * @param string|array<int, array<string, mixed>> $input
     */
    public function generateText(string|array $input, ?string $systemInstruction = null, float $temperature = 0.4): string
    {
        $payload = [
            'model'             => $this->model,
            'input'             => $input,
            'store'             => false,
            'generation_config' => [
                'temperature'    => $temperature,
                'thinking_level' => 'low',
            ],
        ];

        if ($systemInstruction !== null && $systemInstruction !== '') {
            $payload['system_instruction'] = $systemInstruction;
        }

        $body = $this->postInteraction($payload);
        return $this->extractOutputText($body);
    }

    /**
     * Call Gemini Interactions API with structured JSON schema output and return decoded associative array.
     *
     * @param string|array<int, array<string, mixed>> $input
     * @param array<string, mixed>                    $schema
     *
     * @return array<string, mixed>
     */
    public function generateJson(string|array $input, array $schema, ?string $systemInstruction = null, float $temperature = 0.2): array
    {
        $payload = [
            'model'             => $this->model,
            'input'             => $input,
            'store'             => false,
            'generation_config' => [
                'temperature'    => $temperature,
                'thinking_level' => 'low',
            ],
            'response_format'   => [
                'type'      => 'text',
                'mime_type' => 'application/json',
                'schema'    => $schema,
            ],
        ];

        if ($systemInstruction !== null && $systemInstruction !== '') {
            $payload['system_instruction'] = $systemInstruction;
        }

        $body = $this->postInteraction($payload);
        $rawText = trim($this->extractOutputText($body));

        if (str_starts_with($rawText, '```')) {
            $rawText = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawText) ?? $rawText;
        }

        $decoded = json_decode($rawText, true);
        if (!is_array($decoded)) {
            throw new RuntimeException('Respon AI tidak dapat diproses sebagai JSON yang valid.');
        }

        return $decoded;
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function postInteraction(array $payload): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('GEMINI_API_KEY belum diatur di file .env. Tambahkan API key Gemini Anda lalu coba lagi.');
        }

        @set_time_limit(90);

        $modelsToTry = array_values(array_unique(array_merge([$this->model], self::FALLBACK_MODELS)));
        $lastError = 'Gagal terhubung ke Gemini API.';

        foreach ($modelsToTry as $idx => $modelName) {
            $payload['model'] = $modelName;
            // Some lightweight models may not support thinking_level; omit on fallback lite models
            if (str_contains($modelName, 'flash-lite') && isset($payload['generation_config']['thinking_level'])) {
                unset($payload['generation_config']['thinking_level']);
            }

            $ch = curl_init(self::INTERACTIONS_ENDPOINT);
            if ($ch === false) {
                throw new RuntimeException('Gagal menginisialisasi koneksi cURL ke Gemini API.');
            }

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => [
                    'x-goog-api-key: ' . $this->apiKey,
                    'Content-Type: application/json',
                ],
                CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT        => 45,
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            ]);

            $raw    = curl_exec($ch);
            $err    = curl_error($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($raw === false || $err !== '') {
                $lastError = 'Koneksi ke Gemini API gagal: ' . $err;
                if ($idx < count($modelsToTry) - 1) {
                    usleep(400000);
                    continue;
                }
                throw new RuntimeException($lastError);
            }

            $data = json_decode((string) $raw, true);

            if ($status >= 200 && $status < 300 && is_array($data)) {
                return $data;
            }

            $apiMsg = $data['error']['message'] ?? ('HTTP ' . $status . ' dari Gemini API.');
            $lastError = 'Gemini API error: ' . $apiMsg;

            // Retry with next fallback model on transient overload / rate limit / model unavailable
            $isTransient = in_array($status, [429, 500, 502, 503, 504], true)
                || stripos($apiMsg, 'high demand') !== false
                || stripos($apiMsg, 'overloaded') !== false
                || stripos($apiMsg, 'unavailable') !== false;

            if ($isTransient && $idx < count($modelsToTry) - 1) {
                usleep(500000);
                continue;
            }

            throw new RuntimeException($lastError);
        }

        throw new RuntimeException($lastError);
    }

    /**
     * Extract text output from Interactions API response steps (or outputs fallback).
     *
     * @param array<string, mixed> $body
     */
    private function extractOutputText(array $body): string
    {
        $parts = [];

        if (!empty($body['steps']) && is_array($body['steps'])) {
            foreach ($body['steps'] as $step) {
                if (($step['type'] ?? '') === 'model_output' && !empty($step['content']) && is_array($step['content'])) {
                    foreach ($step['content'] as $item) {
                        if (($item['type'] ?? '') === 'text' && isset($item['text'])) {
                            $parts[] = (string) $item['text'];
                        }
                    }
                }
            }
        }

        if (empty($parts) && !empty($body['outputs']) && is_array($body['outputs'])) {
            foreach ($body['outputs'] as $item) {
                if (($item['type'] ?? '') === 'text' && isset($item['text'])) {
                    $parts[] = (string) $item['text'];
                }
            }
        }

        $text = trim(implode("\n", $parts));
        if ($text === '') {
            throw new RuntimeException('AI tidak menghasilkan teks jawaban.');
        }

        return $text;
    }
}
