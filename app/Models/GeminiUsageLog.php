<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeminiUsageLog extends Model
{
    protected $fillable = [
        'user_id',
        'chat_session_id',
        'model',
        'status',
        'http_status',
        'prompt_tokens',
        'output_tokens',
        'total_tokens',
    ];

    protected function casts(): array
    {
        return [
            'http_status' => 'integer',
            'prompt_tokens' => 'integer',
            'output_tokens' => 'integer',
            'total_tokens' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chatSession(): BelongsTo
    {
        return $this->belongsTo(ChatSession::class);
    }

    /**
     * Awal hari reset kuota Google AI Studio (Pacific Time / America/Los_Angeles)
     * dikonversi ke timezone aplikasi agar perbandingan created_at konsisten.
     */
    public function scopeTodayQuotaWindow(Builder $query): Builder
    {
        $startOfPtDay = Carbon::now('America/Los_Angeles')
            ->startOfDay()
            ->setTimezone(config('app.timezone', 'UTC'));

        return $query->where('created_at', '>=', $startOfPtDay);
    }

    public function scopeBillable(Builder $query): Builder
    {
        return $query->whereIn('status', ['success', 'safety_blocked']);
    }
}
