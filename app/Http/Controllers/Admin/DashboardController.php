<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\ExamplePrompt;
use App\Models\Favorite;
use App\Models\GeminiUsageLog;
use App\Models\Prompt;
use App\Models\Topic;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * GET /admin/dashboard
     * Tampilkan dashboard ringkasan statistik dan aktivitas sistem untuk Admin.
     */
    public function index(): View
    {
        // 1. Stat Ringkasan Sistem
        $stats = [
            'total_users'          => User::where('role', 'anak')->count(),
            'total_admins'         => User::where('role', 'admin')->count(),
            'total_topics'         => Topic::count(),
            'total_prompts'        => Prompt::count(),
            'total_example_prompts'=> ExamplePrompt::count(),
            'total_sessions'       => ChatSession::count(),
            'total_messages'       => ChatMessage::count(),
            'total_favorites'      => Favorite::count(),
        ];

        // 2. Topik Terpopuler (Diurutkan dari sesi terbanyak)
        $popularTopics = Topic::withCount(['chatSessions', 'examplePrompts'])
            ->orderBy('chat_sessions_count', 'desc')
            ->take(5)
            ->get();

        // 3. Pengguna Terbaru (Siswa 10-14th)
        $recentUsers = User::where('role', 'anak')
            ->withCount('chatSessions')
            ->latest()
            ->take(5)
            ->get();

        // 4. Sesi Chat Terbaru Sistem
        $recentSessions = ChatSession::with(['user:id,name,email', 'topic:id,name,slug'])
            ->withCount('messages')
            ->latest()
            ->take(5)
            ->get();

        // 5. Tren Percakapan 7 Hari Terakhir
        $trendDates = [];
        $trendCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trendDates[] = $date->locale('id')->isoFormat('dd, D MMM');
            $trendCounts[] = ChatSession::whereDate('created_at', $date)->count();
        }

        // 6. Distribusi Minat Topik Pelajaran
        $allTopics = Topic::withCount('chatSessions')->orderBy('chat_sessions_count', 'desc')->get();
        $topicNames = $allTopics->pluck('name')->toArray();
        $topicCounts = $allTopics->pluck('chat_sessions_count')->toArray();

        // 7. Statistik API Gemini Asli dari gemini_usage_logs (Reset Pacific Time)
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

        $tokenTotals = GeminiUsageLog::billable()
            ->selectRaw('COALESCE(SUM(prompt_tokens), 0) as prompt_tokens, COALESCE(SUM(output_tokens), 0) as output_tokens, COALESCE(SUM(total_tokens), 0) as total_tokens')
            ->first();

        $promptTokens = (int) ($tokenTotals->prompt_tokens ?? 0);
        $outputTokens = (int) ($tokenTotals->output_tokens ?? 0);
        $totalTokens = (int) ($tokenTotals->total_tokens ?? 0);

        return view('admin.dashboard', compact(
            'stats',
            'popularTopics',
            'recentUsers',
            'recentSessions',
            'trendDates',
            'trendCounts',
            'topicNames',
            'topicCounts',
            'todayApiRequests',
            'todayFailedAttempts',
            'dailyRpdLimit',
            'rpdPercentage',
            'modelUsageBreakdown',
            'promptTokens',
            'outputTokens',
            'totalTokens'
        ));
    }
}
