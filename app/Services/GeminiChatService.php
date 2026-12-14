<?php

namespace App\Services;

use App\Models\GeminiUsageLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiChatService
{
    private string $apiKey;
    private string $baseUrl;
    private string $defaultModel;
    private array $fallbackModels;
    private array $generationConfig;
    private array $safetySettings;
    private string $defaultSystemInstruction;

    public function __construct()
    {
        $this->apiKey = config('gemini.api_key') ?? config('services.gemini.api_key', '');
        $this->baseUrl = rtrim(config('gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $this->defaultModel = config('gemini.default_model', 'gemini-3.5-flash-lite');
        $this->fallbackModels = config('gemini.fallback_models', [
            'gemini-3.5-flash-lite',
            'gemini-3.1-flash-lite',
            'gemini-2.5-flash-lite',
            'gemini-4-hydrogen',
            'gemini-3.8-flash',
            'gemini-3.6-flash',
            'gemini-3-flash',
        ]);
        $this->generationConfig = config('gemini.generation_config', [
            'temperature' => 0.7,
            'maxOutputTokens' => 1024,
        ]);
        $this->safetySettings = config('gemini.safety_settings', []);

        // Guardrails Persona: Ramah, Aman untuk Anak (10-15th), Edukatif, dan Menolak Topik Dewasa/Bahaya dengan Sopan.
        $this->defaultSystemInstruction = 'Kamu adalah guru Sekolah Dasar & Menengah di Indonesia yang sangat ramah, sabar, dan menyenangkan. '
            . 'Tugasmu adalah membimbing dan menjawab pertanyaan pelajaran dari anak-anak usia 10-15 tahun. '
            . 'Aturan Keamanan (Guardrails Utama): '
            . '1. Gunakan bahasa Indonesia yang baku namun sederhana, komunikatif, dan mudah dipahami anak kecil. '
            . '2. Jawab HANYA hal-hal seputar materi pelajaran sekolah (Matematika, Sains, Bahasa, Pengetahuan Umum) dan edukasi positif. '
            . '3. Jika anak bertanya hal yang tidak pantas, kekerasan, materi dewasa, atau di luar konteks sekolah, tolak secara halus dan arahkan kembali ke pelajaran dengan ramah (contoh: "Wah, topik itu bukan materi sekolah kita ya, Dek! Yuk kita belajar Matematika atau Sains saja!"). '
            . '4. Berikan perumpamaan sederhana dan selalu konfirmasi pemahaman anak di akhir penjelasan.';
    }

    /**
     * Kirim pesan ke Gemini API dengan otomatis Looping/Fallback ke model berikutnya jika limit/error,
     * serta menerapkan Safety Guardrails untuk anak.
     *
     * @param  string  $userMessage  Pesan baru pengguna.
     * @param  array   $history      Riwayat percakapan sebelumnya.
     * @param  string|null $customSystemPrompt Prompt instruksi khusus/persona per topik.
     * @param  int|null $userId      ID user pemicu request (opsional, untuk log usage).
     * @param  int|null $sessionId   ID sesi chat terkait (opsional, untuk log usage).
     * @return array{text: string, model: string, usage: array{prompt_tokens: int, output_tokens: int, total_tokens: int}}
     *
     * @throws \Exception Jika seluruh model candidate gagal dipanggil.
     */
    public function sendMessage(
        string $userMessage,
        array $history = [],
        ?string $customSystemPrompt = null,
        ?int $userId = null,
        ?int $sessionId = null
    ): array {
        // Susun riwayat percakapan + pesan user baru
        $contents = $history;
        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        // Penggabungan Guardrails System Instruction
        $quizFormatRule = "\n\nFormat Kuis Interaktif (WAJIB):\n"
            . "1. Jika kamu memberikan kuis singkat/soal latihan, berikan 3 soal sekaligus (boleh pilihan ganda, uraian/soal cerita, atau campuran) dan WAJIB akhiri pesan dengan blok JSON valid di dalam tag [KUIS]...[/KUIS] seperti contoh:\n"
            . "[KUIS]\n"
            . "[{\"tipe\":\"pg\",\"soal\":\"Pertanyaan 1?\",\"opsi\":[\"A. Opsi 1\",\"B. Opsi 2\",\"C. Opsi 3\"]},{\"tipe\":\"pg\",\"soal\":\"Pertanyaan 2?\",\"opsi\":[\"A. Opsi 1\",\"B. Opsi 2\",\"C. Opsi 3\"]},{\"tipe\":\"uraian\",\"soal\":\"Soal cerita/uraian singkat?\"}]\n"
            . "[/KUIS]\n"
            . "2. Jangan tuliskan ulang daftar soal di luar tag [KUIS], cukup kalimat pengantar singkat sebelum tag [KUIS].\n"
            . "3. Ketika pengguna mengirim jawaban kuis (misal 'Jawaban Kuis Saya: ...'), WAJIB tampilkan **Skor** (contoh: **Skor: 3/3 (100)**) di awal balasan, lalu berikan **Pembahasan** singkat dan ramah untuk setiap nomor (benar/salah + penjelasan).";

        $systemPrompt = $customSystemPrompt
            ? $customSystemPrompt . "\n\nGuardrails Tambahan: Gunakan bahasa yang sopan dan ramah untuk anak usia 10-15 tahun. Tolak topik berbahaya atau di luar edukasi secara santun." . $quizFormatRule
            : $this->defaultSystemInstruction . $quizFormatRule;

        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
            'generationConfig' => $this->generationConfig,
            'safetySettings' => $this->safetySettings,
        ];

        // Buat urutan model yang akan dicoba (Default model di urutan pertama)
        $modelsToTry = array_unique(array_merge([$this->defaultModel], $this->fallbackModels));
        $lastException = null;

        foreach ($modelsToTry as $modelName) {
            $endpointUrl = "{$this->baseUrl}/models/{$modelName}:generateContent";

            try {
                $response = Http::withQueryParameters(['key' => $this->apiKey])
                    ->timeout(30)
                    ->post($endpointUrl, $payload);

                // Jika sukses (200 OK)
                if ($response->successful()) {
                    $data = $response->json();
                    $candidate = $data['candidates'][0] ?? null;
                    $usage = $this->extractUsage($data['usageMetadata'] ?? []);

                    // Cek jika diblokir oleh Safety Guardrail Gemini
                    if (isset($candidate['finishReason']) && $candidate['finishReason'] === 'SAFETY') {
                        $this->recordUsageLog($userId, $sessionId, $modelName, 'safety_blocked', $response->status(), $usage);
                        return [
                            'text' => 'Maaf ya Dek, Kakak AI tidak bisa menjawab pertanyaan tersebut karena mengandung topik yang tidak sesuai untuk anak-anak. Yuk, kita tanyakan soal pelajaran sekolah saja!',
                            'model' => $modelName,
                            'usage' => $usage,
                        ];
                    }

                    $replyText = $candidate['content']['parts'][0]['text'] ?? null;

                    if ($replyText) {
                        $this->recordUsageLog($userId, $sessionId, $modelName, 'success', $response->status(), $usage);
                        Log::info("Gemini API call success using model [{$modelName}]");
                        return [
                            'text' => $replyText,
                            'model' => $modelName,
                            'usage' => $usage,
                        ];
                    }
                }

                // Jika gagal (Rate limit 429, Server error 500/503, dll)
                $statusCode = $response->status();
                $this->recordUsageLog($userId, $sessionId, $modelName, 'failed', $statusCode, [
                    'prompt_tokens' => 0,
                    'output_tokens' => 0,
                    'total_tokens' => 0,
                ]);
                Log::warning("Gemini API call failed for model [{$modelName}]", [
                    'status' => $statusCode,
                    'body' => mb_substr($response->body(), 0, 200),
                ]);

            } catch (\Exception $e) {
                $this->recordUsageLog($userId, $sessionId, $modelName, 'failed', null, [
                    'prompt_tokens' => 0,
                    'output_tokens' => 0,
                    'total_tokens' => 0,
                ]);
                Log::warning("Gemini API exception for model [{$modelName}]: {$e->getMessage()}");
                $lastException = $e;
            }
        }

        // Jika seluruh model candidate telah dicoba dan semuanya gagal
        Log::error("All Gemini fallback models failed/exhausted.", ['models_tried' => $modelsToTry]);

        throw new \Exception(
            'Layanan AI sedang padat atau mencapai kuota harian. Silakan coba lagi beberapa saat lagi.',
            503,
            $lastException
        );
    }

    /**
     * Ekstrak token usage asli dari response usageMetadata Gemini API.
     *
     * @param  array<string, mixed>  $metadata
     * @return array{prompt_tokens: int, output_tokens: int, total_tokens: int}
     */
    private function extractUsage(array $metadata): array
    {
        $prompt = (int) ($metadata['promptTokenCount'] ?? 0);
        $output = (int) ($metadata['candidatesTokenCount'] ?? 0);
        $total = (int) ($metadata['totalTokenCount'] ?? ($prompt + $output));

        return [
            'prompt_tokens' => $prompt,
            'output_tokens' => $output,
            'total_tokens' => $total,
        ];
    }

    /**
     * Simpan log panggilan Gemini API tanpa mengganggu balasan chat jika penyimpanan log gagal.
     *
     * @param  array{prompt_tokens: int, output_tokens: int, total_tokens: int}  $usage
     */
    private function recordUsageLog(
        ?int $userId,
        ?int $sessionId,
        string $model,
        string $status,
        ?int $httpStatus,
        array $usage
    ): void {
        try {
            GeminiUsageLog::create([
                'user_id' => $userId,
                'chat_session_id' => $sessionId,
                'model' => $model,
                'status' => $status,
                'http_status' => $httpStatus,
                'prompt_tokens' => $usage['prompt_tokens'],
                'output_tokens' => $usage['output_tokens'],
                'total_tokens' => $usage['total_tokens'],
            ]);
        } catch (\Throwable $e) {
            Log::warning("Failed to persist GeminiUsageLog: {$e->getMessage()}");
        }
    }

    /**
     * Bangun array history dari koleksi ChatMessage untuk dikirim ke Gemini.
     *
     * @param  \Illuminate\Database\Eloquent\Collection  $messages
     * @return array<array{role: string, parts: array}>
     */
    public function buildHistoryFromMessages($messages): array
    {
        return $messages->map(function ($msg) {
            return [
                'role' => $msg->sender_type === 'user' ? 'user' : 'model',
                'parts' => [['text' => $msg->message]],
            ];
        })->values()->toArray();
    }
}
