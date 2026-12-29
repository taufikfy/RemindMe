<?php

namespace App\Libraries;

use RuntimeException;

class GeminiService
{
    /** @var list<string> */
    private const FALLBACK_MODELS = [
        'gemini-3.8-flash',
        'gemini-3.6-flash',
        'gemini-2.5-flash',
        'gemini-2.5-flash-lite',
    ];

    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = trim((string) (env('GEMINI_API_KEY') ?: getenv('GEMINI_API_KEY') ?: ''));
        $envModel     = trim((string) (env('GEMINI_MODEL') ?: getenv('GEMINI_MODEL') ?: ''));
        $this->model  = $envModel !== '' ? $envModel : 'gemini-3.8-flash';
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    /**
     * Call Gemini generateContent API and return plain text output.
     *
     * @param string|array<int, array<string, mixed>> $input
     */
    public function generateText(string|array $input, ?string $systemInstruction = null, float $temperature = 0.4): string
    {
        $payload = [
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => $this->normalizeParts($input),
                ],
            ],
            'generationConfig' => [
                'temperature' => $temperature,
            ],
        ];

        if ($systemInstruction !== null && $systemInstruction !== '') {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $systemInstruction]],
            ];
        }

        $body = $this->postGenerateContent($payload);

        return $this->extractOutputText($body);
    }

    /**
     * Call Gemini generateContent API with structured JSON schema output.
     *
     * @param string|array<int, array<string, mixed>> $input
     * @param array<string, mixed>                    $schema
     *
     * @return array<string, mixed>
     */
    public function generateJson(string|array $input, array $schema, ?string $systemInstruction = null, float $temperature = 0.2): array
    {
        $schemaHint = "\n\nRespond ONLY with valid JSON matching this schema:\n" . json_encode($schema, JSON_UNESCAPED_UNICODE);
        $fullSystem = trim((string) $systemInstruction) . $schemaHint;

        $payload = [
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => $this->normalizeParts($input),
                ],
            ],
            'systemInstruction' => [
                'parts' => [['text' => $fullSystem]],
            ],
            'generationConfig' => [
                'temperature'      => $temperature,
                'responseMimeType' => 'application/json',
            ],
        ];

        $body    = $this->postGenerateContent($payload);
        $rawText = trim($this->extractOutputText($body));

        if (str_starts_with($rawText, '```')) {
            $rawText = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $rawText) ?? $rawText;
        }

        $decoded = json_decode($rawText, true);
        if (! is_array($decoded)) {
            throw new RuntimeException('Respon AI tidak dapat diproses sebagai JSON yang valid.');
        }

        return $decoded;
    }

    /**
     * @param string|array<int, array<string, mixed>> $input
     *
     * @return list<array<string, mixed>>
     */
    private function normalizeParts(string|array $input): array
    {
        if (is_string($input)) {
            return [['text' => $input]];
        }

        $parts = [];
        foreach ($input as $item) {
            if (! is_array($item)) {
                continue;
            }
            $type = (string) ($item['type'] ?? 'text');
            if ($type === 'document' && ! empty($item['data'])) {
                $parts[] = [
                    'inlineData' => [
                        'mimeType' => (string) ($item['mime_type'] ?? 'application/pdf'),
                        'data'     => (string) $item['data'],
                    ],
                ];
            } elseif (isset($item['text'])) {
                $parts[] = ['text' => (string) $item['text']];
            }
        }

        return $parts !== [] ? $parts : [['text' => '']];
    }

    /**
     * @param array<string, mixed> $payload
     *
     * @return array<string, mixed>
     */
    private function postGenerateContent(array $payload): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('GEMINI_API_KEY belum diatur di Environment Variables. Tambahkan API key Gemini Anda lalu coba lagi.');
        }

        @set_time_limit(60);

        $modelsToTry = array_values(array_unique(array_merge([$this->model], self::FALLBACK_MODELS)));
        $lastError   = 'Gagal terhubung ke Gemini API.';

        foreach ($modelsToTry as $idx => $modelName) {
            $requestPayload = $payload;
            $requestPayload['generationConfig'] = $requestPayload['generationConfig'] ?? [];
            if (str_starts_with($modelName, 'gemini-3')) {
                $requestPayload['generationConfig']['thinkingConfig'] = ['thinkingLevel' => 'LOW'];
            } elseif (str_starts_with($modelName, 'gemini-2.5')) {
                $requestPayload['generationConfig']['thinkingConfig'] = ['thinkingBudget' => 0];
            }

            $endpoint = sprintf(
                'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
                rawurlencode($modelName)
            );

            $ch = curl_init($endpoint);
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
                CURLOPT_POSTFIELDS     => json_encode($requestPayload, JSON_UNESCAPED_UNICODE),
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
            ]);

            $raw    = curl_exec($ch);
            $err    = curl_error($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($raw === false || $err !== '') {
                $lastError = 'Koneksi ke Gemini API gagal: ' . $err;
                if ($idx < count($modelsToTry) - 1) {
                    usleep(300000);
                    continue;
                }
                throw new RuntimeException($lastError);
            }

            $data = json_decode((string) $raw, true);

            if ($status >= 200 && $status < 300 && is_array($data)) {
                return $data;
            }

            $apiMsg    = $data['error']['message'] ?? ('HTTP ' . $status . ' dari Gemini API.');
            $lastError = 'Gemini API error: ' . $apiMsg;

            $isRetryable = in_array($status, [400, 404, 429, 500, 502, 503, 504], true)
                || stripos($apiMsg, 'not found') !== false
                || stripos($apiMsg, 'no longer available') !== false
                || stripos($apiMsg, 'high demand') !== false
                || stripos($apiMsg, 'overloaded') !== false
                || stripos($apiMsg, 'unavailable') !== false;

            if ($isRetryable && $idx < count($modelsToTry) - 1) {
                usleep(350000);
                continue;
            }

            throw new RuntimeException($lastError);
        }

        throw new RuntimeException($lastError);
    }

    /**
     * @param array<string, mixed> $body
     */
    private function extractOutputText(array $body): string
    {
        $parts = [];
        $candidateParts = $body['candidates'][0]['content']['parts'] ?? [];
        if (is_array($candidateParts)) {
            foreach ($candidateParts as $part) {
                if (isset($part['text'])) {
                    $parts[] = (string) $part['text'];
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
