<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Favorite;
use App\Models\GeminiUsageLog;
use App\Models\Topic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    /**
     * Tampilkan halaman statistik analitik & pemantauan API.
     */
    public function index(): View
    {
        $today = Carbon::today();

        // 1. Penggunaan API Gemini Asli dari gemini_usage_logs (Reset Pacific Time)
        $modelRpdLimits = config('gemini.model_rpd_limits', [
            'gemini-3.5-flash-lite' => 500,
            'gemini-3.1-flash-lite' => 500,
        ]);

        $usageByModel = GeminiUsageLog::todayQuotaWindow()
            ->billable()
            ->selectRaw('model, COUNT(*) as used_count')
            ->groupBy('model')
            ->pluck('used_count', 'model');

        $modelUsageBreakdown = [];
        foreach ($modelRpdLimits as $modelName => $limit) {
            $used = (int) ($usageByModel[$modelName] ?? 0);
            $modelUsageBreakdown[] = [
                'model' => $modelName,
                'used' => $used,
                'limit' => $limit,
                'percentage' => $limit > 0 ? min(100, round(($used / $limit) * 100, 1)) : 0,
            ];
        }

        $todayApiRequests = (int) $usageByModel->sum();
        $todayFailedAttempts = GeminiUsageLog::todayQuotaWindow()->where('status', 'failed')->count();
        $dailyRpdLimit = (int) array_sum($modelRpdLimits);
        $rpdPercentage = $dailyRpdLimit > 0 ? min(100, round(($todayApiRequests / $dailyRpdLimit) * 100, 1)) : 0;

        // 2. Total Token Asli dari usageMetadata Gemini API
        $tokenTotals = GeminiUsageLog::billable()
            ->selectRaw('COALESCE(SUM(prompt_tokens), 0) as prompt_tokens, COALESCE(SUM(output_tokens), 0) as output_tokens, COALESCE(SUM(total_tokens), 0) as total_tokens')
            ->first();

        $promptTokens = (int) ($tokenTotals->prompt_tokens ?? 0);
        $outputTokens = (int) ($tokenTotals->output_tokens ?? 0);
        $estimatedTokens = (int) ($tokenTotals->total_tokens ?? 0);
        $totalCharacters = ChatMessage::query()->pluck('message')->sum(fn ($m) => mb_strlen($m ?? ''));

        // 3. Tren Percakapan 7 Hari Terakhir (Line Chart)
        $trendDates = [];
        $trendCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trendDates[] = $date->locale('id')->isoFormat('dd, D MMM');
            $trendCounts[] = ChatSession::whereDate('created_at', $date)->count();
        }

        // 4. Distribusi Minat Topik Pelajaran (Donut Chart)
        $topics = Topic::withCount('chatSessions')->get();
        $topicNames = $topics->pluck('name')->toArray();
        $topicCounts = $topics->pluck('chat_sessions_count')->toArray();

        // 5. Metrik Tambahan
        $totalFavorites = Favorite::count();
        $totalActiveStudents = User::where('role', 'anak')->whereHas('chatSessions')->count();
        $totalSessions = ChatSession::count();
        $totalMessages = ChatMessage::count();

        return view('admin.statistics', compact(
            'todayApiRequests',
            'todayFailedAttempts',
            'dailyRpdLimit',
            'rpdPercentage',
            'modelUsageBreakdown',
            'promptTokens',
            'outputTokens',
            'totalCharacters',
            'estimatedTokens',
            'trendDates',
            'trendCounts',
            'topics',
            'topicNames',
            'topicCounts',
            'totalFavorites',
            'totalActiveStudents',
            'totalSessions',
            'totalMessages'
        ));
    }
}
