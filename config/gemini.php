<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Google Gemini API Configuration
    |--------------------------------------------------------------------------
    |
    | API Key, Base Endpoint, Default Model, and Fallback Candidates.
    | Dapatkan API Key gratis di: https://aistudio.google.com/app/apikey
    |
    */

    'api_key' => env('GEMINI_API_KEY'),

    'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),

    /*
    | Model Utama: Gemini 3.5 Flash Lite (15 RPM | 500 RPD).
    */
    'default_model' => env('GEMINI_DEFAULT_MODEL', 'gemini-3.5-flash-lite'),

    /*
    |--------------------------------------------------------------------------
    | Model Candidates untuk Looping / Fallback Otomatis
    |--------------------------------------------------------------------------
    |
    | Diurutkan dari kuota terbanyak (RPD & RPM) untuk model text-out Gemini:
    | 1. gemini-3.5-flash-lite (15 RPM | 500 RPD) -> Utama
    | 2. gemini-3.1-flash-lite (15 RPM | 500 RPD) -> Fallback 1
    | 3. gemini-2.5-flash-lite (10 RPM | 20 RPD)  -> Fallback 2
    | 4. gemini-4-hydrogen     (5 RPM  | 20 RPD)  -> Fallback 3
    | 5. gemini-3.8-flash      (5 RPM  | 20 RPD)  -> Fallback 4
    | 6. gemini-3.6-flash      (5 RPM  | 20 RPD)  -> Fallback 5
    | 7. gemini-3-flash        (5 RPM  | 20 RPD)  -> Fallback 6
    |
    */
    'fallback_models' => [
        'gemini-3.5-flash-lite',
        'gemini-3.1-flash-lite',
        'gemini-2.5-flash-lite',
        'gemini-4-hydrogen',
        'gemini-3.8-flash',
        'gemini-3.6-flash',
        'gemini-3-flash',
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Kuota Harian (RPD) per Model
    |--------------------------------------------------------------------------
    |
    | Mengacu pada tabel Rate Limits Google AI Studio akun aktif.
    | Digunakan untuk menampilkan pemakaian RPD per model di Dashboard Admin.
    |
    */
    'model_rpd_limits' => [
        'gemini-3.5-flash-lite' => 500,
        'gemini-3.1-flash-lite' => 500,
        'gemini-2.5-flash-lite' => 20,
        'gemini-4-hydrogen'     => 20,
        'gemini-3.8-flash'      => 20,
        'gemini-3.6-flash'      => 20,
        'gemini-3-flash'        => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Safety Guardrails Settings (Keamanan Anak-Anak)
    |--------------------------------------------------------------------------
    |
    | Menyaring konten berbahaya, ujaran kebencian, pelecehan, dan seksual.
    |
    */
    'safety_settings' => [
        [
            'category'  => 'HARM_CATEGORY_HARASSMENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE',
        ],
        [
            'category'  => 'HARM_CATEGORY_HATE_SPEECH',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE',
        ],
        [
            'category'  => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
            'threshold' => 'BLOCK_LOW_AND_ABOVE',
        ],
        [
            'category'  => 'HARM_CATEGORY_DANGEROUS_CONTENT',
            'threshold' => 'BLOCK_MEDIUM_AND_ABOVE',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Parameter Generasi Default
    |--------------------------------------------------------------------------
    */
    'generation_config' => [
        'temperature'       => 0.7,
        'top_p'             => 0.9,
        'top_k'             => 40,
        'maxOutputTokens'   => 1024,
    ],

];