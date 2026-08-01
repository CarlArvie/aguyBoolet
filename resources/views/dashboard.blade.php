<x-layouts.app title="Dashboard">
    <!-- Floating Section Navigation -->
    <div class="fixed right-6 top-1/2 z-50 -translate-y-1/2 hidden lg:flex flex-col gap-4">
        <a href="#section-overview" class="group relative flex items-center justify-end">
            <span class="absolute right-8 rounded-md bg-zinc-900/90 border border-white/10 px-2 py-1 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100 whitespace-nowrap">Overview</span>
            <div class="h-2 w-2 rounded-full bg-white/20 ring-2 ring-transparent transition-all group-hover:bg-orange-500 group-hover:ring-orange-500/20 active-dot" id="dot-overview"></div>
        </a>
        <a href="#section-weekly" class="group relative flex items-center justify-end">
            <span class="absolute right-8 rounded-md bg-zinc-900/90 border border-white/10 px-2 py-1 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100 whitespace-nowrap">Weekly Totals</span>
            <div class="h-2 w-2 rounded-full bg-white/20 ring-2 ring-transparent transition-all group-hover:bg-orange-500 group-hover:ring-orange-500/20" id="dot-weekly"></div>
        </a>
        <a href="#section-activity" class="group relative flex items-center justify-end">
            <span class="absolute right-8 rounded-md bg-zinc-900/90 border border-white/10 px-2 py-1 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100 whitespace-nowrap">Activity Trend</span>
            <div class="h-2 w-2 rounded-full bg-white/20 ring-2 ring-transparent transition-all group-hover:bg-orange-500 group-hover:ring-orange-500/20" id="dot-activity"></div>
        </a>
        <a href="#section-entries" class="group relative flex items-center justify-end">
            <span class="absolute right-8 rounded-md bg-zinc-900/90 border border-white/10 px-2 py-1 text-xs font-medium text-white opacity-0 transition-opacity group-hover:opacity-100 whitespace-nowrap">All Entries</span>
            <div class="h-2 w-2 rounded-full bg-white/20 ring-2 ring-transparent transition-all group-hover:bg-orange-500 group-hover:ring-orange-500/20" id="dot-entries"></div>
        </a>
    </div>

    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-md border border-green-500/20 bg-green-500/10 px-4 py-3 text-sm text-green-400">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-md border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Alerts Container -->
        <div id="alerts-container" class="space-y-4 mb-6"></div>

        <section id="section-overview" class="rounded-2xl border border-white/10 bg-zinc-900/40 p-6 shadow-xl backdrop-blur-md fade-up mb-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-500/20 text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p id="live-clock" class="text-2xl font-bold tracking-tight text-white">--:--:--</p>
                        <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">{{ now()->format('l, F d') }}</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                    <form action="{{ route('time-entries.quick-store') }}" method="POST" class="w-full sm:w-auto">
                        @csrf
                        <button id="btn-quick-clock" type="submit" class="group relative flex w-full items-center justify-center gap-3 overflow-hidden rounded-xl bg-gradient-to-r from-orange-600 to-amber-500 px-8 py-3.5 text-sm font-bold text-white shadow-[0_0_20px_rgba(249,115,22,0.4)] transition-all hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:grayscale disabled:pointer-events-none">
                            <span id="quick-clock-text">Clock In Morning</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:translate-x-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </form>
                    <a href="{{ route('time-entries.create') }}" class="flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-bold text-zinc-300 transition-all hover:bg-white/10" wire:navigate.hover>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        Add New Entry
                    </a>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm transition-colors hover:border-white/10 hover:bg-zinc-900/80">
                <div class="flex items-center gap-3 mb-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-500/20 text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <p class="text-sm font-medium text-zinc-400">Total Hours</p>
                </div>
                <p id="total-hours" class="text-3xl font-bold tracking-tight text-white">-</p>
            </div>

            <div class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm transition-colors hover:border-white/10 hover:bg-zinc-900/80">
                <div class="flex items-center gap-3 mb-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-500/20 text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <p class="text-sm font-medium text-zinc-400">Target Hours</p>
                </div>
                <p id="target-hours" class="text-3xl font-bold tracking-tight text-white">-</p>
            </div>

            <div class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm transition-colors hover:border-white/10 hover:bg-zinc-900/80">
                <div class="flex items-center gap-3 mb-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/20 text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 2.5 8 5l2.5 2.5"/><path d="M13.5 21.5 16 19l-2.5-2.5"/><path d="M8 5h4a8 8 0 0 1 0 16h-4"/><path d="M16 19h-4a8 8 0 0 1 0-16h4"/></svg>
                    </div>
                    <p id="goal-forecast-status" class="text-sm font-medium text-zinc-400">Estimated Goal Date</p>
                </div>
                <p id="goal-forecast-value" class="text-3xl font-bold tracking-tight text-white">-</p>
                <p id="goal-forecast-meta" class="mt-2 text-xs font-medium text-zinc-500">-</p>
            </div>
        </div>

        <div class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm transition-colors hover:border-white/10 hover:bg-zinc-900/80">
            <div class="mb-3 flex items-center justify-between text-sm">
                <p class="font-medium text-zinc-300">Progress</p>
                <p id="progress-percent" class="font-bold text-orange-500">0.00%</p>
            </div>
            <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-800">
                <div id="progress-bar" class="h-full rounded-full bg-gradient-to-r from-orange-600 to-amber-400 shadow-[0_0_10px_rgba(249,115,22,0.5)] transition-all duration-1000 ease-out" style="width: 0%;"></div>
            </div>
            <div class="mt-3 flex items-center justify-between">
                <p id="progress-summary" class="text-xs font-medium text-zinc-500">- / - hours</p>
            </div>
        </div>

        <section id="section-weekly" class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm">
            <h2 class="text-lg font-semibold text-white">Weekly Totals</h2>
            <p class="mb-4 text-sm text-zinc-400">Grouped by Monday to Sunday.</p>
            <div class="overflow-x-auto rounded-lg border border-white/5 bg-black/20">
                <table class="min-w-full border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-white/5 bg-white/5 text-left text-zinc-400">
                            <th class="px-4 py-3 font-medium">Week</th>
                            <th class="px-4 py-3 font-medium">Range</th>
                            <th class="px-4 py-3 text-right font-medium">Hours</th>
                        </tr>
                    </thead>
                    <tbody id="weekly-totals-body" class="divide-y divide-white/5">
                        <tr>
                            <td colspan="3" class="px-4 py-8 text-center text-zinc-500">
                                <div class="flex items-center justify-center gap-2">
                                    <span class="h-4 w-4 animate-spin rounded-full border-2 border-orange-500 border-t-transparent"></span>
                                    Loading weekly totals...
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Data Visualization Chart -->
        <section id="section-activity" class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm mb-6">
            <h2 class="text-lg font-semibold text-white mb-4">Activity Trend</h2>
            <div class="h-64 w-full">
                <canvas id="activity-chart"></canvas>
            </div>
        </section>

        <section id="section-entries" class="rounded-xl border border-white/5 bg-zinc-900/60 p-5 shadow-sm">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-semibold text-white">All Time Entries</h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('time-entries.export.csv') }}" class="flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-400 transition-colors hover:border-orange-500/50 hover:bg-orange-500/10 hover:text-orange-500" title="Export to CSV">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            CSV
                        </a>
                        <a href="{{ route('time-entries.export.pdf') }}" class="flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-400 transition-colors hover:border-red-500/50 hover:bg-red-500/10 hover:text-red-500" title="Export to PDF">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15h3a2 2 0 0 1 0 4h-3v-4Z"/><path d="M17 15h-3v4"/><path d="M14 17h2"/></svg>
                            PDF
                        </a>
                    </div>
                </div>
                <div class="relative w-full md:w-72">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-zinc-500"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <input type="text" id="search-input" placeholder="Search by Date (e.g. 2024-05)..." class="block w-full rounded-lg border border-white/10 bg-black/20 py-2 pl-9 pr-3 text-sm text-zinc-200 placeholder-zinc-600 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors">
                </div>
            </div>

            <div id="db-loading" class="mb-4 flex items-center gap-3 rounded-lg border border-orange-500/20 bg-orange-500/10 px-4 py-3 text-sm text-orange-400">
                <span class="h-4 w-4 animate-spin rounded-full border-2 border-orange-500 border-t-transparent"></span>
                Fetching data from database...
            </div>

            <p id="db-error" class="mb-4 hidden rounded-lg border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                Failed to fetch dashboard data. Please refresh.
            </p>

            <div class="overflow-x-auto rounded-lg border border-white/5 bg-black/20">
                <table class="min-w-full border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-white/5 bg-white/5 text-left text-zinc-400">
                            <th class="px-4 py-3 font-medium">Date</th>
                            <th class="px-4 py-3 font-medium hidden sm:table-cell">Morn. In</th>
                            <th class="px-4 py-3 font-medium hidden sm:table-cell">Morn. Out</th>
                            <th class="px-4 py-3 font-medium hidden sm:table-cell">Aft. In</th>
                            <th class="px-4 py-3 font-medium hidden sm:table-cell">Aft. Out</th>
                            <th class="px-4 py-3 font-medium">Hours</th>
                            <th class="px-4 py-3 font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody id="entries-body" class="divide-y divide-white/5">
                    </tbody>
                </table>
            </div>

            <div id="pagination-controls" class="mt-5 flex flex-wrap items-center justify-between gap-4 hidden">
                <p class="text-sm text-zinc-400">Showing page <span id="current-page-text" class="font-medium text-white">1</span> of <span id="last-page-text" class="font-medium text-white">1</span> <span class="pl-2 text-zinc-500">(<span id="total-records-text">0</span> entries)</span></p>
                <div class="flex items-center gap-2">
                    <button id="btn-prev-page" class="flex items-center justify-center rounded-lg border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-zinc-300 transition-colors hover:bg-white/10 hover:text-white disabled:pointer-events-none disabled:opacity-50">Previous</button>
                    <button id="btn-next-page" class="flex items-center justify-center rounded-lg border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-zinc-300 transition-colors hover:bg-white/10 hover:text-white disabled:pointer-events-none disabled:opacity-50">Next</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="delete-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/80 p-4 opacity-0 pointer-events-none transition-opacity duration-200">
        <div class="w-full max-w-md scale-95 transform rounded-2xl border border-white/5 bg-zinc-900/80 p-6 shadow-2xl backdrop-blur-md transition-transform duration-200" id="delete-modal-content">
            <h3 class="text-xl font-bold text-white mb-2">Secure Deletion</h3>
            <p class="mb-6 text-sm text-zinc-400">Please enter your current password to confirm you want to permanently delete this time entry.</p>

            <form id="delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                
                <div class="mb-6">
                    <input type="password" name="password" id="delete-password" required placeholder="Enter your password" class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white focus:border-red-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-red-500 transition-colors">
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="rounded-lg px-4 py-2 text-sm font-medium text-zinc-300 transition-colors hover:bg-white/5 hover:text-white">Cancel</button>
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-zinc-900 shadow-[0_0_15px_rgba(220,38,38,0.3)]">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const loading = document.getElementById('db-loading');
            const error = document.getElementById('db-error');
            const entriesBody = document.getElementById('entries-body');
            const totalHoursNode = document.getElementById('total-hours');
            const targetHoursNode = document.getElementById('target-hours');
            const progressPercentNode = document.getElementById('progress-percent');
            const progressSummaryNode = document.getElementById('progress-summary');
            const progressBar = document.getElementById('progress-bar');
            const weeklyTotalsBodyNode = document.getElementById('weekly-totals-body');
            const goalForecastStatusNode = document.getElementById('goal-forecast-status');
            const goalForecastValueNode = document.getElementById('goal-forecast-value');
            const goalForecastMetaNode = document.getElementById('goal-forecast-meta');
            const quickClockText = document.getElementById('quick-clock-text');
            const btnQuickClock = document.getElementById('btn-quick-clock');
            const liveClockNode = document.getElementById('live-clock');
            const alertsContainer = document.getElementById('alerts-container');

            const searchInput = document.getElementById('search-input');
            const paginationControls = document.getElementById('pagination-controls');
            const currentPageText = document.getElementById('current-page-text');
            const lastPageText = document.getElementById('last-page-text');
            const totalRecordsText = document.getElementById('total-records-text');
            const btnPrevPage = document.getElementById('btn-prev-page');
            const btnNextPage = document.getElementById('btn-next-page');

            let currentPage = 1;
            let currentSearch = '';
            let abortController = null;
            let searchTimeout = null;
            let activityChart = null;

            const escapeHtml = (value) => String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            const hideLoading = () => {
                if (loading) {
                    loading.classList.add('hidden');
                }
            };

            const initChart = (chartData) => {
                const ctx = document.getElementById('activity-chart').getContext('2d');
                
                if (activityChart) {
                    activityChart.destroy();
                }

                const labels = chartData.map(d => d.date);
                const values = chartData.map(d => d.hours);

                activityChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Hours Worked',
                            data: values,
                            borderColor: '#f97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#f97316',
                            pointBorderColor: '#fff',
                            pointHoverRadius: 6,
                            pointRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(24, 24, 27, 0.9)',
                                titleColor: '#fff',
                                bodyColor: '#f97316',
                                borderColor: 'rgba(255, 255, 255, 0.1)',
                                borderWidth: 1,
                                padding: 12,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' hours';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: '#71717a', font: { size: 10 } }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: '#71717a', font: { size: 10 }, maxRotation: 45, minRotation: 45 }
                            }
                        }
                    }
                });
            };

            const fetchData = (shouldScroll = false) => {
                if (loading) loading.classList.remove('hidden');
                if (error) error.classList.add('hidden');
                
                if (abortController) {
                    abortController.abort();
                }
                abortController = new AbortController();

                const url = new URL(@json(route('dashboard.data')));
                url.searchParams.set('page', currentPage);
                if (currentSearch) {
                    url.searchParams.set('search', currentSearch);
                }

                fetch(url.toString(), {
                    signal: abortController.signal,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error('Failed request');
                        }
                        return response.json();
                    })
                    .then((data) => {
                        totalHoursNode.textContent = data.total_hours;
                        targetHoursNode.textContent = data.target_hours;
                        progressPercentNode.textContent = `${data.progress_percent}%`;
                        const remainingHours = Number(data.goal_forecast?.remaining_hours ?? Math.max(0, Number(data.target_hours || 0) - Number(data.total_hours || 0))).toFixed(2);
                        progressSummaryNode.textContent = `${data.total_hours} / ${data.target_hours} hours | ${remainingHours} remaining`;
                        progressBar.style.width = `${data.progress_percent}%`;

                        const goalForecast = data.goal_forecast ?? {};
                        const forecastStatusMap = {
                            reached: 'Goal Reached',
                            forecasted: 'Estimated Goal Date',
                            not_available: 'Goal Forecast',
                        };
                        goalForecastStatusNode.textContent = forecastStatusMap[goalForecast.status] ?? 'Goal Forecast';
                        goalForecastValueNode.textContent = goalForecast.display_value ?? '-';
                        goalForecastMetaNode.textContent = goalForecast.description ?? '-';

                        if (data.chart_data && Array.isArray(data.chart_data)) {
                            initChart(data.chart_data);
                        }

                        if (!Array.isArray(data.weekly_totals) || data.weekly_totals.length === 0) {
                            weeklyTotalsBodyNode.innerHTML = `
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-zinc-500">
                                        No weekly totals yet.
                                    </td>
                                </tr>
                            `;
                        } else {
                            weeklyTotalsBodyNode.innerHTML = data.weekly_totals.map((week) => `
                                <tr class="transition-colors hover:bg-white/5">
                                    <td class="px-4 py-3 font-medium text-zinc-200">${escapeHtml(week.week_label ?? '-')}</td>
                                    <td class="px-4 py-3 text-zinc-400">${escapeHtml(week.range ?? '-')}</td>
                                    <td class="px-4 py-3 text-right font-medium text-zinc-300">${escapeHtml(week.hours ?? '0.00')}</td>
                                </tr>
                            `).join('');
                        }

                        if (!Array.isArray(data.entries) || data.entries.length === 0) {
                            entriesBody.innerHTML = `
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-zinc-500">No time entries found.</td>
                                </tr>
                            `;
                            paginationControls.classList.add('hidden');
                            return;
                        }

                        entriesBody.innerHTML = data.entries.map((entry) => `
                            <tr class="transition-colors hover:bg-white/5 text-zinc-400">
                                <td class="px-4 py-3 font-medium text-zinc-200">${escapeHtml(entry.work_date ?? '-')}</td>
                                <td class="px-4 py-3 hidden sm:table-cell">${escapeHtml(entry.morning_in ?? '-')}</td>
                                <td class="px-4 py-3 hidden sm:table-cell">${escapeHtml(entry.morning_out ?? '-')}</td>
                                <td class="px-4 py-3 hidden sm:table-cell">${escapeHtml(entry.afternoon_in ?? '-')}</td>
                                <td class="px-4 py-3 hidden sm:table-cell">${escapeHtml(entry.afternoon_out ?? '-')}</td>
                                <td class="px-4 py-3 font-medium text-orange-400">${escapeHtml(entry.daily_hours ?? '0.00')}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5 sm:gap-2">
                                        <a href="/time-entry/${entry.id}" class="rounded-md border border-white/10 bg-white/5 p-1.5 sm:px-3 sm:py-1 text-xs font-medium text-zinc-300 transition-colors hover:bg-white/10 hover:text-white" title="View" wire:navigate.hover>
                                            <span class="hidden sm:inline">View</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sm:hidden"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        <a href="/time-entry?date=${encodeURIComponent(entry.work_date_raw ?? '')}" class="rounded-md border border-orange-500/30 bg-orange-500/10 p-1.5 sm:px-3 sm:py-1 text-xs font-medium text-orange-400 transition-colors hover:bg-orange-500/20 hover:text-orange-300" title="Edit" wire:navigate.hover>
                                            <span class="hidden sm:inline">Edit</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sm:hidden"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </a>
                                        <button type="button" onclick="openDeleteModal('/time-entry/${entry.id}')" class="rounded-md border border-red-500/30 bg-red-500/10 p-1.5 sm:px-3 sm:py-1 text-xs font-medium text-red-400 transition-colors hover:bg-red-500/20 hover:text-red-300" title="Delete">
                                            <span class="hidden sm:inline">Delete</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="sm:hidden"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `).join('');

                        // Update pagination UI
                        paginationControls.classList.remove('hidden');
                        currentPageText.textContent = data.current_page;
                        lastPageText.textContent = data.last_page;
                        totalRecordsText.textContent = data.total;

                        btnPrevPage.disabled = data.current_page <= 1;
                        btnNextPage.disabled = data.current_page >= data.last_page;
                        currentPage = data.current_page;

                        // Warnings & Reminders
                        alertsContainer.innerHTML = '';
                        
                        // Daily Reminder Logic
                        if (data.next_slot && data.next_slot !== 'Completed') {
                            const reminder = document.createElement('div');
                            reminder.className = 'flex items-center gap-3 rounded-xl border border-orange-500/20 bg-orange-500/10 p-4 text-sm text-orange-600 dark:text-orange-200 shadow-lg backdrop-blur-md animate-fade-in';
                            reminder.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-500 flex-shrink-0"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                <span><strong>Daily Reminder:</strong> You haven't finished logging your hours for today. Your next action is: <strong>${data.next_slot}</strong>.</span>
                            `;
                            alertsContainer.appendChild(reminder);
                        }

                        if (data.warnings && data.warnings.length > 0) {
                            data.warnings.forEach(warning => {
                                const alert = document.createElement('div');
                                alert.className = 'flex items-center gap-3 rounded-xl border border-amber-500/20 bg-amber-500/10 p-4 text-sm text-amber-200 shadow-lg backdrop-blur-md animate-fade-in';
                                alert.innerHTML = `
                                     <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-500 flex-shrink-0"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                     <span>${warning}</span>
                                `;
                                alertsContainer.appendChild(alert);
                            });
                        }

                        if (data.next_slot) {
                            if (data.next_slot === 'Completed') {
                                quickClockText.textContent = 'Day Completed';
                                btnQuickClock.disabled = true;
                            } else {
                                quickClockText.textContent = `Clock In ${data.next_slot}`;
                                if (data.next_slot.includes('Out')) {
                                    quickClockText.textContent = `Clock Out ${data.next_slot.replace(' Out', '')}`;
                                }
                                btnQuickClock.disabled = false;
                            }
                        }
                    })
                    .catch((err) => {
                        console.error('Fetch Error:', err);
                        if (err.name === 'AbortError') return; // Ignore dom aborts
                        if (error) {
                            error.classList.remove('hidden');
                        }
                        weeklyTotalsBodyNode.innerHTML = `
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-red-500/70">
                                    Unable to load weekly totals.
                                </td>
                            </tr>
                        `;
                        entriesBody.innerHTML = `
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-red-500/70">Unable to load entries.</td>
                            </tr>
                        `;
                    })
                    .finally(() => {
                        hideLoading();
                        if (shouldScroll) {
                            entriesBody.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    });
            };

            // Event Listeners
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentSearch = e.target.value.trim();
                    currentPage = 1;
                    fetchData();
                }, 400); // 400ms debounce
            });

            btnPrevPage.addEventListener('click', () => {
                currentPage = Math.max(1, currentPage - 1);
                fetchData(true);
            });

            btnNextPage.addEventListener('click', () => {
                currentPage += 1;
                fetchData(true);
            });

            // Initial Load
            fetchData();

            // Intersection Observer for Floating Nav
            const observerOptions = {
                root: null,
                rootMargin: '-20% 0px -70% 0px',
                threshold: 0
            };

            const observerCallback = (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const id = entry.target.id.replace('section-', '');
                        // Reset all dots
                        document.querySelectorAll('.fixed.right-6 div').forEach(dot => {
                            dot.classList.remove('bg-orange-500', 'ring-orange-500/20', 'scale-125');
                            dot.classList.add('bg-white/20');
                        });
                        // Highlight active dot
                        const activeDot = document.getElementById(`dot-${id}`);
                        if (activeDot) {
                            activeDot.classList.remove('bg-white/20');
                            activeDot.classList.add('bg-orange-500', 'ring-orange-500/20', 'scale-125');
                        }
                    }
                });
            };

            const observer = new IntersectionObserver(observerCallback, observerOptions);
            document.querySelectorAll('section[id^="section-"]').forEach(section => {
                observer.observe(section);
            });

            // Smooth Scroll for dots
            document.querySelectorAll('.fixed.right-6 a').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Live Clock
            const updateClock = () => {
                const now = new Date();
                liveClockNode.textContent = now.toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
            };
            setInterval(updateClock, 1000);
            updateClock();

            window.openDeleteModal = function(url) {
                const modal = document.getElementById('delete-modal');
                const content = document.getElementById('delete-modal-content');
                document.getElementById('delete-form').action = url;
                document.getElementById('delete-password').value = '';
                
                modal.classList.remove('opacity-0', 'pointer-events-none');
                content.classList.remove('scale-95');
                
                // Delay focus slightly to allow modal to transition in
                setTimeout(() => {
                    document.getElementById('delete-password').focus();
                }, 100);
            };

            window.closeDeleteModal = function() {
                const modal = document.getElementById('delete-modal');
                const content = document.getElementById('delete-modal-content');
                
                modal.classList.add('opacity-0', 'pointer-events-none');
                content.classList.add('scale-95');
            };
        })();
    </script>
</x-layouts.app>
