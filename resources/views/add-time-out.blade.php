    <x-layouts.app title="Add Time In/Out">
    @php
        $entry = $entry ?? null;
        $selectedDate = old('work_date', $selectedDate ?? now()->toDateString());
        $formatTime = function ($value) {
            if (!$value) {
                return '';
            }

            try {
                $time = \Carbon\Carbon::parse($value);
                return $time->format('H:i');
            } catch (\Exception $e) {
                return '';
            }
        };
    @endphp

    <div class="flex items-center gap-3 md:gap-5">
        <div class="shrink-0">
            <a
                id="btn-prev"
                href="{{ $previousEntry ? route('time-entries.create', ['date' => $previousEntry->work_date->toDateString()]) : '#' }}"
                data-date="{{ $previousEntry?->work_date?->toDateString() }}"
                aria-disabled="{{ $previousEntry ? 'false' : 'true' }}"
                class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-zinc-900/60 text-zinc-400 shadow-lg backdrop-blur-md transition-all hover:scale-105 hover:bg-white/10 hover:text-white {{ $previousEntry ? '' : 'pointer-events-none opacity-30 cursor-not-allowed' }}"
                aria-label="Previous entry"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>

        <div
            id="time-entry-card"
            data-entry-endpoint="{{ route('time-entries.data') }}"
            data-create-url="{{ route('time-entries.create') }}"
            data-current-date="{{ $selectedDate }}"
            class="relative w-full rounded-2xl border border-white/5 bg-zinc-900/70 p-6 md:p-8 shadow-xl fade-up"
        >
            <div
                id="card-loader"
                class="pointer-events-none absolute inset-0 z-10 hidden items-center justify-center rounded-2xl bg-zinc-950/40 backdrop-blur-sm transition-all"
                aria-hidden="true"
            >
                <div class="flex items-center gap-3 rounded-full border border-white/10 bg-zinc-900/80 px-5 py-2.5 text-sm font-medium text-orange-400 shadow-2xl">
                    <span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-orange-500 border-t-transparent"></span>
                    Loading entry...
                </div>
            </div>
            <div class="mb-8 border-b border-white/5 pb-4">
                <h1 class="text-2xl font-bold tracking-tight text-white">Time Entry</h1>    
                <p class="mt-1 text-sm text-zinc-400">Record your morning and afternoon hours.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('time'))
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first('time') }}
                </div>
            @endif

            <form id="time-entry-form" method="POST" action="{{ route('time-entries.store') }}" class="space-y-6">
                @csrf

                <div class="mb-6">
                    <label for="work_date" class="mb-1.5 block text-sm font-medium text-zinc-300">Date</label>
                    <input
                        id="work_date"
                        name="work_date"
                        type="date"
                        value="{{ $selectedDate }}"
                        class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors [&::-webkit-calendar-picker-indicator]:invert"
                    >
                    @error('work_date')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                        <div class="mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-400"><path d="M12 2v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="M2 12h2"/><path d="m4.93 19.07 1.41-1.41"/><path d="M12 20v2"/><path d="m19.07 19.07-1.41-1.41"/><path d="M20 12h2"/><path d="m19.07 4.93-1.41 1.41"/><circle cx="12" cy="12" r="4"/></svg>
                            <h2 class="text-sm font-semibold text-zinc-200">Morning Shift</h2>
                        </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="morning_in" class="mb-1.5 block text-xs font-medium text-zinc-400">Time In</label>
                                    <div class="relative group">
                                        <button type="button" class="btn-now absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-zinc-500 transition-colors hover:text-orange-500 focus:outline-none" title="Set to current time">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        </button>
                                        <input
                                            id="morning_in"
                                            name="morning_in"
                                            type="time"
                                            value="{{ old('morning_in', $formatTime($entry?->morning_in)) }}"
                                            class="block w-full rounded-lg border border-white/10 bg-black/20 py-2.5 pl-10 pr-3 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors [&::-webkit-calendar-picker-indicator]:invert"
                                        >
                                    </div>
                                    @error('morning_in')
                                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                    <p id="warning-morning_in" class="mt-1.5 text-xs text-amber-500 hidden"></p>
                                </div>

                                <div>
                                    <label for="morning_out" class="mb-1.5 block text-xs font-medium text-zinc-400">Time Out</label>
                                    <div class="relative group">
                                        <button type="button" class="btn-now absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-zinc-500 transition-colors hover:text-orange-500 focus:outline-none" title="Set to current time">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        </button>
                                        <input
                                            id="morning_out"
                                            name="morning_out"
                                            type="time"
                                            value="{{ old('morning_out', $formatTime($entry?->morning_out)) }}"
                                            class="block w-full rounded-lg border border-white/10 bg-black/20 py-2.5 pl-10 pr-3 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors [&::-webkit-calendar-picker-indicator]:invert"
                                        >
                                    </div>
                                    @error('morning_out')
                                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                    <p id="warning-morning_out" class="mt-1.5 text-xs text-amber-500 hidden"></p>
                                </div>
                            </div>
                    </div>

                    <div class="rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                        <div class="mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <h2 class="text-sm font-semibold text-zinc-200">Afternoon Shift</h2>
                        </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="afternoon_in" class="mb-1.5 block text-xs font-medium text-zinc-400">Time In</label>
                                    <div class="relative group">
                                        <button type="button" class="btn-now absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-zinc-500 transition-colors hover:text-orange-500 focus:outline-none" title="Set to current time">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        </button>
                                        <input
                                            id="afternoon_in"
                                            name="afternoon_in"
                                            type="time"
                                            value="{{ old('afternoon_in', $formatTime($entry?->afternoon_in)) }}"
                                            class="block w-full rounded-lg border border-white/10 bg-black/20 py-2.5 pl-10 pr-3 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors [&::-webkit-calendar-picker-indicator]:invert"
                                        >
                                    </div>
                                    @error('afternoon_in')
                                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                    <p id="warning-afternoon_in" class="mt-1.5 text-xs text-amber-500 hidden"></p>
                                </div>

                                <div>
                                    <label for="afternoon_out" class="mb-1.5 block text-xs font-medium text-zinc-400">Time Out</label>
                                    <div class="relative group">
                                        <button type="button" class="btn-now absolute left-2 top-1/2 -translate-y-1/2 p-1.5 text-zinc-500 transition-colors hover:text-orange-500 focus:outline-none" title="Set to current time">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        </button>
                                        <input
                                            id="afternoon_out"
                                            name="afternoon_out"
                                            type="time"
                                            value="{{ old('afternoon_out', $formatTime($entry?->afternoon_out)) }}"
                                            class="block w-full rounded-lg border border-white/10 bg-black/20 py-2.5 pl-10 pr-3 text-sm text-zinc-200 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors [&::-webkit-calendar-picker-indicator]:invert"
                                        >
                                    </div>
                                    @error('afternoon_out')
                                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                    @enderror
                                    <p id="warning-afternoon_out" class="mt-1.5 text-xs text-amber-500 hidden"></p>
                                </div>
                            </div>
                    </div>
                </div>

                <div class="pt-2">
                    <label for="activity_description" class="mb-1.5 block text-sm font-medium text-zinc-300">Activities / Description</label>
                    <textarea
                        id="activity_description"
                        name="activity_description"
                        rows="4"
                        placeholder="Describe your tasks or activities for this day..."
                        class="block w-full rounded-lg border border-white/10 bg-black/20 px-4 py-3 text-sm text-zinc-200 placeholder-zinc-600 focus:border-orange-500 focus:bg-zinc-900/80 focus:outline-none focus:ring-1 focus:ring-orange-500 transition-colors resize-y"
                    >{{ old('activity_description', $entry?->activity_description) }}</textarea>
                    @error('activity_description')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-white/5 pt-6">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg border border-white/10 bg-transparent px-5 py-2.5 text-sm font-medium text-zinc-300 transition-colors hover:bg-white/5 hover:text-white"
                        wire:navigate.hover
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="rounded-lg bg-gradient-to-r from-orange-600 to-amber-500 px-6 py-2.5 text-sm font-medium text-white shadow-[0_0_15px_rgba(249,115,22,0.3)] transition-all hover:opacity-90 hover:shadow-[0_0_20px_rgba(249,115,22,0.5)] active:scale-[0.98]"
                    >
                        Save Time Entry
                    </button>
                </div>
            </form>
        </div>

        <div class="shrink-0">
            <a
                id="btn-next"
                href="{{ $nextEntry ? route('time-entries.create', ['date' => $nextEntry->work_date->toDateString()]) : '#' }}"
                data-date="{{ $nextEntry?->work_date?->toDateString() }}"
                aria-disabled="{{ $nextEntry ? 'false' : 'true' }}"
                class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-zinc-900/60 text-zinc-400 shadow-lg backdrop-blur-md transition-all hover:scale-105 hover:bg-white/10 hover:text-white {{ $nextEntry ? '' : 'pointer-events-none opacity-30 cursor-not-allowed' }}"
                aria-label="Next entry"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </a>
        </div>
    </div>

    <script>
        (() => {
            const card = document.getElementById('time-entry-card');
            if (!card) return;

            const endpoint = card.dataset.entryEndpoint;
            const createUrl = card.dataset.createUrl;
            const workDateInput = document.getElementById('work_date');
            const morningInInput = document.getElementById('morning_in');
            const morningOutInput = document.getElementById('morning_out');
            const afternoonInInput = document.getElementById('afternoon_in');
            const afternoonOutInput = document.getElementById('afternoon_out');
            const activityInput = document.getElementById('activity_description');
            const prevButton = document.getElementById('btn-prev');
            const nextButton = document.getElementById('btn-next');
            const cardLoader = document.getElementById('card-loader');

            let currentDate = card.dataset.currentDate;
            const cache = new Map();
            const inFlight = new Map();
            const prefetchQueue = [];
            const seenPrefetch = new Set();
            const MAX_PREFETCH_CONCURRENT = 15;
            let activePrefetch = 0;
            const MAX_PREFETCH_TOTAL = 1000;
            const MAX_CACHE_ENTRIES = 1000;
            const CACHE_KEY = 'timeEntryCache_v1';
            let cacheOrder = [];

            const loadCache = () => {
                try {
                    const nav = performance.getEntriesByType('navigation')[0];
                    const isBackForward = nav && nav.type === 'back_forward';
                    if (!isBackForward) {
                        localStorage.removeItem(CACHE_KEY);
                        return;
                    }
                    const raw = localStorage.getItem(CACHE_KEY);
                    if (!raw) return;
                    const parsed = JSON.parse(raw);
                    if (!parsed || typeof parsed !== 'object') return;
                    const order = Array.isArray(parsed.order) ? parsed.order : [];
                    const entries = parsed.entries && typeof parsed.entries === 'object' ? parsed.entries : {};
                    cacheOrder = [];
                    order.forEach((date) => {
                        if (entries[date]) {
                            cache.set(date, entries[date]);
                            cacheOrder.push(date);
                            seenPrefetch.add(date);
                        }
                    });
                } catch (error) {
                    console.error(error);
                }
            };

            const persistCache = () => {
                try {
                    const entries = {};
                    cacheOrder.forEach((date) => {
                        if (cache.has(date)) {
                            entries[date] = cache.get(date);
                        }
                    });
                    localStorage.setItem(CACHE_KEY, JSON.stringify({
                        order: cacheOrder,
                        entries,
                    }));
                } catch (error) {
                    console.error(error);
                }
            };

            const rememberCache = (date, data) => {
                if (!date || !data) return;
                cache.set(date, data);
                cacheOrder = cacheOrder.filter((item) => item !== date);
                cacheOrder.unshift(date);
                while (cacheOrder.length > MAX_CACHE_ENTRIES) {
                    const removed = cacheOrder.pop();
                    if (removed) {
                        cache.delete(removed);
                        seenPrefetch.delete(removed);
                    }
                }
                persistCache();
            };

            const setButtonState = (button, targetDate) => {
                if (!button) return;

                if (targetDate) {
                    button.dataset.date = targetDate;
                    button.href = `${createUrl}?date=${encodeURIComponent(targetDate)}`;
                    button.setAttribute('aria-disabled', 'false');
                    button.classList.remove('pointer-events-none', 'opacity-50', 'cursor-not-allowed');
                } else {
                    button.dataset.date = '';
                    button.href = '#';
                    button.setAttribute('aria-disabled', 'true');
                    button.classList.add('pointer-events-none', 'opacity-50', 'cursor-not-allowed');
                }
            };

            const setLoading = (isLoading) => {
                card.classList.toggle('opacity-70', isLoading);
                card.classList.toggle('pointer-events-none', isLoading);
                if (cardLoader) {
                    cardLoader.classList.toggle('hidden', !isLoading);
                    cardLoader.classList.toggle('flex', isLoading);
                }
            };

            const enqueuePrefetch = (date) => {
                if (!date || seenPrefetch.has(date)) return;
                if (seenPrefetch.size >= MAX_PREFETCH_TOTAL) return;
                seenPrefetch.add(date);
                prefetchQueue.push(date);
            };

            const prefetchNeighbors = (payload) => {
                const prevDate = payload.previous_date;
                const nextDate = payload.next_date;

                if (prevDate) {
                    fetchEntry(prevDate, { prefetch: true });
                }

                if (nextDate) {
                    fetchEntry(nextDate, { prefetch: true });
                }
            };

            const updateForm = (payload) => {
                const entry = payload.entry || {};

                workDateInput.value = payload.work_date || '';
                morningInInput.value = entry.morning_in || '';
                morningOutInput.value = entry.morning_out || '';
                afternoonInInput.value = entry.afternoon_in || '';
                afternoonOutInput.value = entry.afternoon_out || '';
                activityInput.value = entry.activity_description || '';

                currentDate = payload.work_date || currentDate;
                setButtonState(prevButton, payload.previous_date);
                setButtonState(nextButton, payload.next_date);

                if (payload.work_date) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('date', payload.work_date);
                    window.history.replaceState({}, '', url);
                }

                prefetchNeighbors(payload);
            };

            const fetchEntry = (date, { prefetch = false } = {}) => {
                if (!endpoint || !date) return;

                if (cache.has(date)) {
                    if (!prefetch) {
                        updateForm(cache.get(date));
                    }
                    return;
                }

                if (inFlight.has(date)) {
                    return;
                }

                if (!prefetch) {
                    setLoading(true);
                }

                inFlight.set(date, true);

                fetch(`${endpoint}?date=${encodeURIComponent(date)}`, {
                    headers: {
                        'Accept': 'application/json',
                    },
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error('Failed to fetch entry data.');
                        }
                        return response.json();
                    })
                    .then((data) => {
                        rememberCache(date, data);
                        if (!prefetch) {
                            updateForm(data);
                        }
                    })
                    .catch((error) => console.error(error))
                    .finally(() => {
                        inFlight.delete(date);
                        if (!prefetch) {
                            setLoading(false);
                        }
                    });
            };

            const pumpPrefetch = () => {
                while (activePrefetch < MAX_PREFETCH_CONCURRENT && prefetchQueue.length) {
                    const date = prefetchQueue.shift();
                    if (!date) continue;
                    if (cache.has(date) || inFlight.has(date)) continue;

                    activePrefetch += 1;
                    inFlight.set(date, true);

                    fetch(`${endpoint}?date=${encodeURIComponent(date)}`, {
                        headers: {
                            'Accept': 'application/json',
                        },
                    })
                        .then((response) => {
                            if (!response.ok) {
                                throw new Error('Failed to fetch entry data.');
                            }
                            return response.json();
                        })
                        .then((data) => {
                            rememberCache(date, data);
                            enqueuePrefetch(data.previous_date);
                            enqueuePrefetch(data.next_date);
                        })
                        .catch((error) => console.error(error))
                        .finally(() => {
                            inFlight.delete(date);
                            activePrefetch -= 1;
                            pumpPrefetch();
                        });
                }
            };

            const seedInitialPrefetch = () => {
                loadCache();
                enqueuePrefetch(prevButton?.dataset?.date || '');
                enqueuePrefetch(nextButton?.dataset?.date || '');
                pumpPrefetch();
            };

            prevButton?.addEventListener('click', (event) => {
                const date = prevButton.dataset.date;
                if (!date) return;
                event.preventDefault();
                fetchEntry(date);
            });

            nextButton?.addEventListener('click', (event) => {
                const date = nextButton.dataset.date;
                if (!date) return;
                event.preventDefault();
                fetchEntry(date);
            });

            // Handle "Now" button clicks
            document.addEventListener('click', (event) => {
                const btn = event.target.closest('.btn-now');
                if (!btn) return;

                event.preventDefault();
                const wrapper = btn.closest('.relative');
                if (!wrapper) return;

                const input = wrapper.querySelector('input[type="time"]');
                if (!input) return;

                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                input.value = `${hours}:${minutes}`;

                // Trigger validation
                validateAll();

                // Subtle visual feedback
                btn.classList.add('text-orange-500', 'scale-110');
                setTimeout(() => {
                    btn.classList.remove('text-orange-500', 'scale-110');
                }, 300);
            });

            const validateAll = () => {
                const ids = ['morning_in', 'morning_out', 'afternoon_in', 'afternoon_out'];
                const values = ids.reduce((acc, id) => {
                    acc[id] = document.getElementById(id).value;
                    return acc;
                }, {});

                // Reset all warnings
                ids.forEach(id => {
                    const w = document.getElementById(`warning-${id}`);
                    if (w) {
                        w.textContent = '';
                        w.classList.add('hidden');
                    }
                });

                // Validation rules
                if (values.morning_in && values.morning_out && values.morning_out < values.morning_in) {
                    showWarning('morning_out', 'Morning Out should be after Morning In.');
                }
                if (values.morning_out && values.afternoon_in && values.afternoon_in < values.morning_out) {
                    showWarning('afternoon_in', 'Afternoon In should be after Morning Out.');
                }
                if (values.afternoon_in && values.afternoon_out && values.afternoon_out < values.afternoon_in) {
                    showWarning('afternoon_out', 'Afternoon Out should be after Afternoon In.');
                }
            };

            const showWarning = (id, msg) => {
                const w = document.getElementById(`warning-${id}`);
                if (w) {
                    w.textContent = msg;
                    w.classList.remove('hidden');
                }
            };

            // Attach listeners to all inputs for real-time validation
            ['morning_in', 'morning_out', 'afternoon_in', 'afternoon_out'].forEach(id => {
                document.getElementById(id).addEventListener('change', validateAll);
                document.getElementById(id).addEventListener('input', validateAll);
            });

            seedInitialPrefetch();
        })();
    </script>
</x-layouts.app>
