<x-layouts.app title="Time Entry Details">
    @php
        $formatTime = function ($time) {
            if (!$time) {
                return '-';
            }

            try {
                return \Carbon\Carbon::parse($time)->format('g:i A');
            } catch (\Exception $e) {
                return '-';
            }
        };
    @endphp

    <div class="flex items-center gap-3 md:gap-5">
        <div class="shrink-0">
            <a
                id="btn-prev"
                href="{{ $previousEntry ? route('time-entries.show', $previousEntry) : '#' }}"
                data-id="{{ $previousEntry?->id }}"
                aria-disabled="{{ $previousEntry ? 'false' : 'true' }}"
                class="flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-zinc-900/60 text-zinc-400 shadow-lg backdrop-blur-md transition-all hover:scale-105 hover:bg-white/10 hover:text-white {{ $previousEntry ? '' : 'pointer-events-none opacity-30 cursor-not-allowed' }}"
                aria-label="Previous entry"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>

        <div
            id="time-entry-card"
            data-show-endpoint-base="{{ url('/time-entry') }}"
            data-current-id="{{ $entry->id }}"
            class="relative w-full space-y-6 rounded-2xl border border-white/5 bg-zinc-900/70 p-6 md:p-8 shadow-xl fade-up"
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
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/5 pb-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-white">Time Entry Details</h1>
                    <p id="entry-date" class="mt-1 flex items-center gap-2 text-sm font-medium text-orange-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        <span>{{ $entry->work_date->format('F d, Y') }}</span>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg border border-white/10 bg-transparent px-4 py-2 text-sm font-medium text-zinc-300 transition-colors hover:bg-white/5 hover:text-white"
                        wire:navigate.hover
                    >
                        Back
                    </a>
                    <a
                        id="edit-entry-link"
                        href="{{ route('time-entries.create', ['date' => $entry->work_date->toDateString()]) }}"
                        class="rounded-lg border border-orange-500/30 bg-orange-500/10 px-4 py-2 text-sm font-medium text-orange-400 transition-colors hover:bg-orange-500/20 hover:text-orange-300"
                        wire:navigate.hover
                    >
                        Edit Entry
                    </a>
                    
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                    <div class="mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-400"><path d="M12 2v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="M2 12h2"/><path d="m4.93 19.07 1.41-1.41"/><path d="M12 20v2"/><path d="m19.07 19.07-1.41-1.41"/><path d="M20 12h2"/><path d="m19.07 4.93-1.41 1.41"/><circle cx="12" cy="12" r="4"/></svg>
                        <h2 class="text-sm font-semibold text-zinc-200">Morning Shift</h2>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between border-b border-white/5 pb-2">
                            <span class="text-sm text-zinc-400">Time In</span>
                            <span id="morning-in" class="font-medium text-white">{{ $formatTime($entry->morning_in) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-zinc-400">Time Out</span>
                            <span id="morning-out" class="font-medium text-white">{{ $formatTime($entry->morning_out) }}</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                    <div class="mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-400"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        <h2 class="text-sm font-semibold text-zinc-200">Afternoon Shift</h2>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between border-b border-white/5 pb-2">
                            <span class="text-sm text-zinc-400">Time In</span>
                            <span id="afternoon-in" class="font-medium text-white">{{ $formatTime($entry->afternoon_in) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-zinc-400">Time Out</span>
                            <span id="afternoon-out" class="font-medium text-white">{{ $formatTime($entry->afternoon_out) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="md:col-span-1 rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                    <h2 class="mb-1 text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Hours</h2>
                    <p id="daily-hours" class="mt-2 text-3xl font-bold tracking-tight text-white">{{ $dailyHours }}</p>
                </div>
                
                <div class="md:col-span-2 rounded-xl border border-white/5 bg-white/5 p-5 transition-colors hover:bg-white/10">
                    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Activities / Description</h2>
                    <p id="activity-description" class="whitespace-pre-wrap text-sm leading-relaxed text-zinc-300">{{ $entry->activity_description ?: 'No description provided for this day.' }}</p>
                </div>
            </div>
        </div>

        <div class="shrink-0">
            <a
                id="btn-next"
                href="{{ $nextEntry ? route('time-entries.show', $nextEntry) : '#' }}"
                data-id="{{ $nextEntry?->id }}"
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

            const baseUrl = card.dataset.showEndpointBase;
            const prevButton = document.getElementById('btn-prev');
            const nextButton = document.getElementById('btn-next');
            const entryDate = document.getElementById('entry-date');
            const morningIn = document.getElementById('morning-in');
            const morningOut = document.getElementById('morning-out');
            const afternoonIn = document.getElementById('afternoon-in');
            const afternoonOut = document.getElementById('afternoon-out');
            const dailyHours = document.getElementById('daily-hours');
            const activity = document.getElementById('activity-description');
            const editLink = document.getElementById('edit-entry-link');
            const cardLoader = document.getElementById('card-loader');

            let currentId = Number(card.dataset.currentId || 0);
            const cache = new Map();
            const inFlight = new Map();
            const prefetchQueue = [];
            const seenPrefetch = new Set();
            const MAX_PREFETCH_CONCURRENT = 15;
            let activePrefetch = 0;
            const MAX_PREFETCH_TOTAL = 1000;
            const CACHE_KEY = 'timeEntryViewCache_v2';
            const MAX_CACHE_ENTRIES = 1000;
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
                    order.forEach((id) => {
                        const numId = Number(id);
                        if (entries[id] && !isNaN(numId)) {
                            cache.set(numId, entries[id]);
                            cacheOrder.push(numId);
                            seenPrefetch.add(numId);
                        }
                    });
                } catch (error) {
                    console.error(error);
                }
            };

            const persistCache = () => {
                try {
                    const entries = {};
                    cacheOrder.forEach((id) => {
                        if (cache.has(id)) {
                            entries[id] = cache.get(id);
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

            const rememberCache = (id, data) => {
                const numId = Number(id);
                if (!numId || isNaN(numId) || !data) return;
                cache.set(numId, data);
                cacheOrder = cacheOrder.filter((item) => item !== numId);
                cacheOrder.unshift(numId);
                while (cacheOrder.length > MAX_CACHE_ENTRIES) {
                    const removed = cacheOrder.pop();
                    if (removed) {
                        cache.delete(removed);
                        seenPrefetch.delete(removed);
                    }
                }
                persistCache();
            };

            const setButtonState = (button, targetId) => {
                if (!button) return;

                if (targetId) {
                    button.dataset.id = targetId;
                    button.href = `${baseUrl}/${targetId}`;
                    button.setAttribute('aria-disabled', 'false');
                    button.classList.remove('pointer-events-none', 'opacity-50', 'cursor-not-allowed');
                } else {
                    button.dataset.id = '';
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

            const enqueuePrefetch = (id) => {
                const numId = Number(id);
                if (!numId || isNaN(numId) || seenPrefetch.has(numId)) return;
                if (seenPrefetch.size >= MAX_PREFETCH_TOTAL) return;
                seenPrefetch.add(numId);
                prefetchQueue.push(numId);
            };

            const prefetchNeighbors = (data) => {
                const prevId = data.previous_id;
                const nextId = data.next_id;

                if (prevId) {
                    fetchEntry(prevId, { prefetch: true });
                }

                if (nextId) {
                    fetchEntry(nextId, { prefetch: true });
                }
            };

            const updateView = (data) => {
                entryDate.textContent = data.work_date_display || '-';
                morningIn.textContent = data.morning_in || '-';
                morningOut.textContent = data.morning_out || '-';
                afternoonIn.textContent = data.afternoon_in || '-';
                afternoonOut.textContent = data.afternoon_out || '-';
                dailyHours.textContent = data.daily_hours || '-';
                activity.textContent = data.activity_description || '-';

                if (editLink && data.edit_url) {
                    editLink.href = data.edit_url;
                }

                currentId = Number(data.id) || currentId;
                setButtonState(prevButton, data.previous_id);
                setButtonState(nextButton, data.next_id);

                if (data.id) {
                    window.history.replaceState({}, '', `${baseUrl}/${data.id}`);
                }

                prefetchNeighbors(data);
            };

            const fetchEntry = (id, { prefetch = false } = {}) => {
                const numId = Number(id);
                if (!baseUrl || !numId || isNaN(numId)) return;

                if (cache.has(numId)) {
                    if (!prefetch) {
                        updateView(cache.get(numId));
                    }
                    return;
                }

                if (inFlight.has(numId)) {
                    return;
                }

                if (!prefetch) {
                    setLoading(true);
                }

                inFlight.set(numId, true);

                fetch(`${baseUrl}/${numId}/data`, {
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
                        rememberCache(numId, data);
                        if (!prefetch) {
                            updateView(data);
                        }
                    })
                    .catch((error) => console.error(error))
                    .finally(() => {
                        inFlight.delete(numId);
                        if (!prefetch) {
                            setLoading(false);
                        }
                    });
            };

            const pumpPrefetch = () => {
                while (activePrefetch < MAX_PREFETCH_CONCURRENT && prefetchQueue.length) {
                    const id = prefetchQueue.shift();
                    const numId = Number(id);
                    if (!numId || isNaN(numId)) continue;
                    if (cache.has(numId) || inFlight.has(numId)) continue;

                    activePrefetch += 1;
                    inFlight.set(numId, true);

                    fetch(`${baseUrl}/${numId}/data`, {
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
                            rememberCache(numId, data);
                            enqueuePrefetch(data.previous_id);
                            enqueuePrefetch(data.next_id);
                        })
                        .catch((error) => console.error(error))
                        .finally(() => {
                            inFlight.delete(numId);
                            activePrefetch -= 1;
                            pumpPrefetch();
                        });
                }
            };

            const seedInitialPrefetch = () => {
                loadCache();
                enqueuePrefetch(prevButton?.dataset?.id || '');
                enqueuePrefetch(nextButton?.dataset?.id || '');
                pumpPrefetch();
            };

            prevButton?.addEventListener('click', (event) => {
                const id = prevButton.dataset.id;
                if (!id) return;
                event.preventDefault();
                fetchEntry(id);
            });

            nextButton?.addEventListener('click', (event) => {
                const id = nextButton.dataset.id;
                if (!id) return;
                event.preventDefault();
                fetchEntry(id);
            });

            seedInitialPrefetch();
        })();
    </script>
</x-layouts.app>
