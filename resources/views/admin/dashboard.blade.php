@extends('layouts.admin')

@section('title', 'Dashboard Admin - EDUKIDS')
@section('page_heading', 'Dashboard Administrator')
@section('page_subheading', 'Ringkasan data siswa, topik pelajaran, prompt Few-Shot, dan aktivitas percakapan')

@section('content')
<div class="space-y-6">

    <!-- 1. Clean Admin Welcome Bar -->
    <section class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1 max-w-2xl">
            <h2 class="font-headline font-bold text-xl sm:text-2xl text-text-primary">
                Selamat Datang, {{ Auth::user()->name }}
            </h2>
            <p class="text-sm text-text-secondary leading-relaxed">
                Kelola materi pembelajaran, prompt Few-Shot, akun pengguna, serta pantau riwayat percakapan siswa di EDUKIDS.
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="/admin/topics"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-[10px] bg-primary hover:bg-primary-hover text-white font-headline font-bold text-sm transition-colors no-underline">
                <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                <span>Kelola Topik</span>
            </a>
            <a href="/admin/prompts"
                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-[10px] bg-bg-canvas border border-border-strong hover:bg-primary-soft text-text-primary hover:text-on-primary-soft font-sans font-semibold text-sm transition-colors no-underline">
                <i class="bi bi-sliders" aria-hidden="true"></i>
                <span>Kelola Prompt</span>
            </a>
        </div>
    </section>

    <!-- 2. Real System Stat Cards -->
    <section aria-label="Ringkasan data sistem" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-[10px] bg-primary-soft text-primary flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-people" aria-hidden="true"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-text-secondary truncate">Siswa Terdaftar</p>
                <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5">
                    {{ $stats['total_users'] }}
                </p>
                <span class="text-xs text-text-secondary">Akun Siswa (10-15th)</span>
            </div>
        </div>

        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-[10px] bg-primary-soft text-primary flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-text-secondary truncate">Topik Pelajaran</p>
                <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5">
                    {{ $stats['total_topics'] }}
                </p>
                <span class="text-xs text-text-secondary">Materi Aktif</span>
            </div>
        </div>

        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-[10px] bg-accent-warm-soft text-accent-warm flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-sliders" aria-hidden="true"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-text-secondary truncate">Prompt Few-Shot</p>
                <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5">
                    {{ $stats['total_prompts'] }}
                </p>
                <span class="text-xs text-text-secondary">Instruksi Model AI</span>
            </div>
        </div>

        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center gap-4">
            <div class="w-11 h-11 rounded-[10px] bg-primary-soft text-primary flex items-center justify-center text-xl shrink-0">
                <i class="bi bi-chat-left-text" aria-hidden="true"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-text-secondary truncate">Total Percakapan</p>
                <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5">
                    {{ $stats['total_sessions'] }}
                </p>
                <span class="text-xs text-text-secondary">{{ $stats['total_messages'] }} pesan terproses</span>
            </div>
        </div>
    </section>

    <!-- 2b. Statistik Penggunaan API Gemini Asli (RPD & usageMetadata Token) -->
    <section aria-label="Statistik penggunaan API Gemini" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-text-secondary">Quota API Gemini (RPD Hari Ini)</p>
                        <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight mt-0.5">
                            {{ number_format($todayApiRequests) }}
                            <span class="text-sm font-semibold text-text-secondary">/ {{ number_format($dailyRpdLimit) }} RPD</span>
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-[10px] bg-primary-soft text-primary flex items-center justify-center text-lg shrink-0">
                        <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full transition-all duration-300" style="width: {{ $todayApiRequests > 0 ? max(2, $rpdPercentage) : 0 }}%"></div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-medium text-text-secondary">
                        <span>Terpakai: {{ $rpdPercentage }}% (reset Pacific Time)</span>
                        <span>Percobaan gagal: {{ number_format($todayFailedAttempts) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-xs font-semibold text-text-secondary">Token Tercatat (Prompt + Output)</p>
                    <p class="font-headline font-extrabold text-2xl text-text-primary leading-tight">
                        {{ number_format($totalTokens) }}
                        <span class="text-sm font-semibold text-primary">Token</span>
                    </p>
                    <p class="text-xs text-text-secondary">
                        Prompt: {{ number_format($promptTokens) }} &bull; Output: {{ number_format($outputTokens) }} (data asli <code>usageMetadata</code>)
                    </p>
                </div>
                <div class="w-10 h-10 rounded-[10px] bg-accent-warm-soft text-accent-warm flex items-center justify-center text-lg shrink-0">
                    <i class="bi bi-cpu" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <!-- Pemakaian RPD per Model -->
        <div class="bg-bg-surface border border-border-default rounded-[12px] p-5 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-headline font-bold text-sm text-text-primary">Pemakaian RPD per Model (Hari Ini, Pacific Time)</h2>
                <a href="/admin/statistics" class="text-xs font-semibold text-primary hover:underline no-underline shrink-0">Lihat Statistik</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($modelUsageBreakdown as $m)
                    <div class="p-3 rounded-[10px] bg-slate-50 border border-slate-200 space-y-1.5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-text-primary truncate">{{ $m['model'] }}</span>
                            <span class="font-bold text-primary shrink-0">{{ $m['used'] }}/{{ $m['limit'] }}</span>
                        </div>
                        <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full" style="width: {{ $m['used'] > 0 ? max(4, $m['percentage']) : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Analytics Charts: 7-Day Trend & Topic Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Tren Percakapan 7 Hari Terakhir -->
        <section class="lg:col-span-7 min-w-0 bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-2 shrink-0">
                <div>
                    <h2 class="font-headline font-bold text-base text-text-primary">Tren Percakapan 7 Hari Terakhir</h2>
                    <p class="text-xs text-text-secondary">Jumlah sesi chat baru yang dimulai siswa setiap hari</p>
                </div>
                <a href="/admin/statistics" class="text-xs font-semibold text-primary hover:underline no-underline shrink-0">Detail Statistik</a>
            </div>

            <div class="relative flex-1 min-h-[260px] w-full min-w-0">
                <canvas id="dashboardTrendChart" aria-label="Grafik tren percakapan 7 hari terakhir" role="img"></canvas>
            </div>
        </section>

        <!-- Distribusi Minat Topik Pelajaran -->
        <section class="lg:col-span-5 min-w-0 bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 flex flex-col gap-4">
            <div class="shrink-0">
                <h2 class="font-headline font-bold text-base text-text-primary">Distribusi Minat Topik</h2>
                <p class="text-xs text-text-secondary">Proporsi sesi percakapan berdasarkan mata pelajaran</p>
            </div>

            @php $hasTopicData = array_sum($topicCounts) > 0; @endphp
            @if($hasTopicData)
                <div class="relative flex-1 min-h-[260px] w-full min-w-0">
                    <canvas id="dashboardTopicChart" aria-label="Grafik distribusi minat topik pelajaran" role="img"></canvas>
                </div>
            @else
                <div class="flex-1 min-h-[260px] flex flex-col items-center justify-center text-center px-4 rounded-[10px] bg-bg-canvas border border-border-default">
                    <i class="bi bi-pie-chart text-3xl text-text-secondary mb-2" aria-hidden="true"></i>
                    <p class="text-sm font-semibold text-text-primary">Belum ada data percakapan topik</p>
                    <p class="text-xs text-text-secondary mt-0.5">Grafik akan muncul setelah siswa memulai sesi chat.</p>
                </div>
            @endif
        </section>
    </div>

    <!-- 4. Quick Navigation Modules -->
    <section class="space-y-3">
        <h2 class="font-headline font-bold text-base text-text-primary">Akses Cepat Data Master</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="/admin/users" class="bg-bg-surface border border-border-default hover:border-primary hover:bg-primary-soft/40 rounded-[12px] p-4 transition-colors no-underline block">
                <div class="flex items-center justify-between mb-2">
                    <i class="bi bi-people text-xl text-primary" aria-hidden="true"></i>
                    <i class="bi bi-chevron-right text-xs text-text-secondary" aria-hidden="true"></i>
                </div>
                <h3 class="font-headline font-bold text-sm text-text-primary">Manajemen Pengguna</h3>
                <p class="text-xs text-text-secondary mt-0.5">Kelola akun siswa dan admin</p>
            </a>

            <a href="/admin/topics" class="bg-bg-surface border border-border-default hover:border-primary hover:bg-primary-soft/40 rounded-[12px] p-4 transition-colors no-underline block">
                <div class="flex items-center justify-between mb-2">
                    <i class="bi bi-journal-bookmark text-xl text-primary" aria-hidden="true"></i>
                    <i class="bi bi-chevron-right text-xs text-text-secondary" aria-hidden="true"></i>
                </div>
                <h3 class="font-headline font-bold text-sm text-text-primary">Manajemen Topik</h3>
                <p class="text-xs text-text-secondary mt-0.5">Tambah atau ubah modul materi</p>
            </a>

            <a href="/admin/prompts" class="bg-bg-surface border border-border-default hover:border-primary hover:bg-primary-soft/40 rounded-[12px] p-4 transition-colors no-underline block">
                <div class="flex items-center justify-between mb-2">
                    <i class="bi bi-sliders text-xl text-accent-warm" aria-hidden="true"></i>
                    <i class="bi bi-chevron-right text-xs text-text-secondary" aria-hidden="true"></i>
                </div>
                <h3 class="font-headline font-bold text-sm text-text-primary">Manajemen Prompt</h3>
                <p class="text-xs text-text-secondary mt-0.5">Atur Few-Shot System Prompts</p>
            </a>

            <a href="/admin/example-prompts" class="bg-bg-surface border border-border-default hover:border-primary hover:bg-primary-soft/40 rounded-[12px] p-4 transition-colors no-underline block">
                <div class="flex items-center justify-between mb-2">
                    <i class="bi bi-chat-quote text-xl text-primary" aria-hidden="true"></i>
                    <i class="bi bi-chevron-right text-xs text-text-secondary" aria-hidden="true"></i>
                </div>
                <h3 class="font-headline font-bold text-sm text-text-primary">Example Prompt</h3>
                <p class="text-xs text-text-secondary mt-0.5">Saran pertanyaan per topik</p>
            </a>
        </div>
    </section>

    <!-- 5. Topik yang Sering Digunakan & Percakapan Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Topik yang Sering Digunakan -->
        <section class="min-w-0 bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-headline font-bold text-base text-text-primary">Topik yang Sering Digunakan</h2>
                    <p class="text-xs text-text-secondary">Diurutkan berdasarkan jumlah sesi percakapan terbanyak</p>
                </div>
                <a href="/admin/topics" class="text-xs font-semibold text-primary hover:underline no-underline shrink-0">Lihat Semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-bg-canvas border-y border-border-default text-text-secondary text-xs font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">Topik</th>
                            <th class="py-2.5 px-3">Sesi Chat</th>
                            <th class="py-2.5 px-3">Saran Pertanyaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-default">
                        @forelse($popularTopics as $topic)
                            <tr class="hover:bg-bg-canvas transition-colors">
                                <td class="py-3 px-3">
                                    <span class="font-semibold text-text-primary block">{{ $topic->name }}</span>
                                    <span class="text-xs text-text-secondary">{{ $topic->slug }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-1 rounded-[8px] bg-primary-soft text-on-primary-soft text-xs font-semibold">
                                        {{ $topic->chat_sessions_count }} sesi
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-text-secondary text-xs font-medium">
                                    {{ $topic->example_prompts_count }} pertanyaan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-sm text-text-secondary">
                                    Belum ada data topik pelajaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Percakapan Terbaru -->
        <section class="bg-bg-surface border border-border-default rounded-[12px] p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-headline font-bold text-base text-text-primary">Percakapan Terbaru</h2>
                    <p class="text-xs text-text-secondary">Daftar sesi chat terbaru yang dibuat siswa</p>
                </div>
                <a href="/admin/chat-history" class="text-xs font-semibold text-primary hover:underline no-underline shrink-0">Lihat Semua</a>
            </div>

            <div class="space-y-2.5">
                @forelse($recentSessions as $session)
                    <div class="p-3.5 rounded-[10px] bg-bg-canvas border border-border-default flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="font-headline font-bold text-sm text-text-primary truncate">{{ $session->title }}</span>
                                <span class="px-2 py-0.5 rounded-[6px] bg-primary-soft text-on-primary-soft font-semibold text-[11px] shrink-0">
                                    {{ $session->topic->name ?? 'Umum' }}
                                </span>
                            </div>
                            <p class="text-xs text-text-secondary truncate">
                                Oleh <span class="font-semibold text-text-primary">{{ $session->user->name ?? 'Siswa' }}</span> ({{ $session->messages_count }} pesan)
                            </p>
                        </div>
                        <span class="text-xs text-text-secondary shrink-0">
                            {{ $session->created_at->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <div class="py-6 text-center text-sm text-text-secondary">
                        Belum ada sesi percakapan siswa.
                    </div>
                @endforelse
            </div>
        </section>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
    window.addEventListener('load', () => {
        if (typeof Chart === 'undefined') return;

        const trendDates = @json($trendDates);
        const trendCounts = @json($trendCounts);
        const topicNames = @json($topicNames);
        const topicCounts = @json($topicCounts);

        // Merah, Kuning, Hijau, Biru (solid, no gradients)
        const topicColors = ['#DC2626', '#EAB308', '#16A34A', '#1D4ED8', '#475569'];

        const trendCanvas = document.getElementById('dashboardTrendChart');
        if (trendCanvas) {
            new Chart(trendCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: trendDates,
                    datasets: [{
                        label: 'Sesi Chat Baru',
                        data: trendCounts,
                        borderColor: '#1D4ED8',
                        backgroundColor: 'rgba(29, 78, 216, 0.08)',
                        fill: true,
                        tension: 0.25,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#1D4ED8',
                        pointBorderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            bodyFont: { family: 'Source Sans 3', size: 13 },
                            padding: 10,
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Source Sans 3', size: 11, weight: '600' }, color: '#475569' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0' },
                            ticks: { stepSize: 1, precision: 0, font: { family: 'Source Sans 3', size: 11, weight: '600' }, color: '#475569' }
                        }
                    }
                }
            });
        }

        const topicCanvas = document.getElementById('dashboardTopicChart');
        if (topicCanvas) {
            new Chart(topicCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: topicNames,
                    datasets: [{
                        data: topicCounts,
                        backgroundColor: topicColors.slice(0, topicNames.length),
                        borderWidth: 2,
                        borderColor: '#FFFFFF',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { family: 'Source Sans 3', size: 12, weight: '600' },
                                color: '#0F172A',
                                padding: 12,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            bodyFont: { family: 'Source Sans 3', size: 13 },
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    cutout: '62%'
                }
            });
        }
    });
</script>
@endpush
