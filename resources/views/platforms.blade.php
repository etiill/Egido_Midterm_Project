<x-layouts.app :title="__('Platforms')">
    @once
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    @endonce
    @php
        $withGamesPercent = ($stats['totalPlatforms'] ?? 0) > 0
            ? round(($stats['withGames'] / $stats['totalPlatforms']) * 100)
            : 0;
    @endphp
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900 dark:border-green-800 dark:bg-green-900/40 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-800 dark:bg-red-900/40 dark:text-red-200">
                <p class="font-semibold">We couldn't save the platform:</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Platforms</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ $stats['totalPlatforms'] }}</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Across all manufacturers</p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Platforms with Games</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                            {{ $stats['withGames'] }}
                            <span class="text-base font-semibold text-neutral-500 dark:text-neutral-300">({{ $withGamesPercent }}%)</span>
                        </h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">{{ $stats['withoutGames'] }} awaiting assignments</p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Release Insight</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">
                            {{ $stats['averageReleaseYear'] ?? '—' }}
                        </h3>
                        @if ($stats['latestPlatform'])
                            <p class="text-xs text-neutral-500 dark:text-neutral-400">
                                Latest: {{ $stats['latestPlatform']->name }} ({{ $stats['latestPlatform']->release_date ?? 'N/A' }})
                            </p>
                        @else
                            <p class="text-xs text-neutral-500 dark:text-neutral-400">Add data to see insights</p>
                        @endif
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1 0v14m7-7H5" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Platform Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex h-full flex-col p-6">
                <!-- Add Platform Form -->
                <div class="mb-6 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-700 dark:bg-neutral-900/50">
                    <h2 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-neutral-100">Add a Platform</h2>
                    <form method="POST" action="{{ route('platforms.store') }}" class="grid gap-4 md:grid-cols-3">
                        @csrf
                        <div class="md:col-span-1">
                            <label for="name" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Name</label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                placeholder="e.g. PlayBox Series X"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-1">
                            <label for="manufacturer" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Manufacturer</label>
                            <input
                                id="manufacturer"
                                name="manufacturer"
                                type="text"
                                value="{{ old('manufacturer') }}"
                                required
                                placeholder="e.g. Microfun"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-1">
                            <label for="release_date" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Release Year</label>
                            <input
                                id="release_date"
                                name="release_date"
                                type="number"
                                min="1970"
                                max="{{ date('Y') }}"
                                value="{{ old('release_date') }}"
                                placeholder="{{ date('Y') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-3">
                            <button type="submit" class="w-full rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 md:w-auto">
                                Save Platform
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Platform List Table -->
                <div class="flex-1 overflow-auto">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Platforms</h2>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            {{ $platforms->count() }} total records
                        </p>
                    </div>
                    @if ($platforms->isEmpty())
                        <div class="rounded-lg border border-dashed border-neutral-300 bg-neutral-50 px-4 py-10 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:bg-neutral-900/40 dark:text-neutral-400">
                            No platforms yet. Add your first platform to get started.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-full">
                                <thead>
                                    <tr class="border-b border-neutral-200 bg-neutral-50 text-xs uppercase tracking-wide text-neutral-600 dark:border-neutral-700 dark:bg-neutral-900/50 dark:text-neutral-400">
                                        <th class="px-4 py-3 text-left">#</th>
                                        <th class="px-4 py-3 text-left">Platform</th>
                                        <th class="px-4 py-3 text-left">Manufacturer</th>
                                        <th class="px-4 py-3 text-left">Release Year</th>
                                        <th class="px-4 py-3 text-left">Games Linked</th>
                                        <th class="px-4 py-3 text-left">Updated</th>
                                        <th class="px-4 py-3 text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                                    @foreach ($platforms as $platform)
                                        <tr
                                            class="transition-colors hover:bg-neutral-50 dark:hover:bg-neutral-800/40"
                                            x-data="{ editOpen: false }"
                                        >
                                            <td class="px-4 py-4 text-sm text-neutral-500 dark:text-neutral-400">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-4">
                                                <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ $platform->name }}</p>
                                                <p class="text-xs text-neutral-500 dark:text-neutral-400">ID: {{ $platform->id }}</p>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">{{ $platform->manufacturer }}</td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">
                                                {{ $platform->release_date ?? '—' }}
                                            </td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">
                                                {{ $platform->games_count }}
                                                <span class="text-xs text-neutral-500 dark:text-neutral-400">games</span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-neutral-500 dark:text-neutral-400">
                                                {{ optional($platform->updated_at)->diffForHumans() ?? '—' }}
                                            </td>
                                            <td class="px-4 py-4 text-sm">
                                                <div class="flex flex-col gap-2 text-left md:flex-row md:items-center">
                                                    <button
                                                        type="button"
                                                        class="w-full rounded border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-600 transition-colors hover:bg-blue-50 dark:border-blue-900/40 dark:text-blue-300 dark:hover:bg-blue-900/30 md:w-auto"
                                                        @click="editOpen = true"
                                                    >
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('platforms.destroy', $platform) }}" onsubmit="return confirm('Delete {{ $platform->name }}? This will unlink its games.');" class="w-full md:w-auto">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="w-full rounded border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 transition-colors hover:bg-red-50 dark:border-red-700/60 dark:text-red-300 dark:hover:bg-red-900/20">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                                <div
                                                    x-cloak
                                                    x-show="editOpen"
                                                    x-transition.opacity
                                                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 p-4"
                                                >
                                                    <div
                                                        x-show="editOpen"
                                                        x-transition.scale
                                                        class="w-full max-w-xl rounded-xl border border-neutral-200 bg-white shadow-2xl dark:border-neutral-700 dark:bg-neutral-900"
                                                    >
                                                        <div class="flex items-center justify-between border-b border-neutral-200 px-6 py-4 dark:border-neutral-800">
                                                            <div>
                                                                <p class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Edit Platform</p>
                                                                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ $platform->name }}</h3>
                                                            </div>
                                                            <button
                                                                type="button"
                                                                class="rounded-full p-2 text-neutral-500 hover:bg-neutral-100 hover:text-neutral-900 dark:text-neutral-400 dark:hover:bg-neutral-800"
                                                                @click="editOpen = false"
                                                            >
                                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                        <form method="POST" action="{{ route('platforms.update', $platform) }}" class="space-y-4 px-6 py-5">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="grid gap-4 md:grid-cols-2">
                                                                <div class="md:col-span-2">
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Name</label>
                                                                    <input
                                                                        type="text"
                                                                        name="name"
                                                                        value="{{ old('name', $platform->name) }}"
                                                                        required
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Manufacturer</label>
                                                                    <input
                                                                        type="text"
                                                                        name="manufacturer"
                                                                        value="{{ old('manufacturer', $platform->manufacturer) }}"
                                                                        required
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Release Year</label>
                                                                    <input
                                                                        type="number"
                                                                        name="release_date"
                                                                        min="1970"
                                                                        max="{{ date('Y') }}"
                                                                        value="{{ old('release_date', $platform->release_date) }}"
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                            </div>
                                                            <div class="flex flex-col gap-3 border-t border-dashed border-neutral-200 pt-4 dark:border-neutral-800 md:flex-row md:justify-end">
                                                                <button
                                                                    type="button"
                                                                    class="rounded border border-neutral-300 px-4 py-2 text-sm font-semibold text-neutral-600 transition-colors hover:bg-neutral-100 dark:border-neutral-700 dark:text-neutral-300 dark:hover:bg-neutral-800"
                                                                    @click="editOpen = false"
                                                                >
                                                                    Cancel
                                                                </button>
                                                                <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                                                                    Update Platform
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
