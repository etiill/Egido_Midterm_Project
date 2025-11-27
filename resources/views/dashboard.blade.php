<x-layouts.app :title="__('Dashboard')">
    @once
        <style>
            [x-cloak] {
                display: none !important;
            }
        </style>
    @endonce
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-900 dark:border-green-800 dark:bg-green-900/40 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 dark:border-red-800 dark:bg-red-900/40 dark:text-red-200">
                <p class="font-semibold">We couldn't save the game:</p>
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
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Total Games</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ $totalGames }}</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Tracked in your collection</p>
                    </div>
                    <div class="rounded-full bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Platforms</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ $totalPlatforms }}</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Available destinations</p>
                    </div>
                    <div class="rounded-full bg-green-100 p-3 dark:bg-green-900/30">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v18l7-5 7 5V3" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 dark:border-neutral-700 dark:bg-neutral-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-neutral-600 dark:text-neutral-400">Platform Coverage</p>
                        <h3 class="mt-2 text-3xl font-bold text-neutral-900 dark:text-neutral-100">{{ $gamesOnPlatformRate }}%</h3>
                        <p class="text-xs text-neutral-500 dark:text-neutral-400">Games with an assigned platform</p>
                    </div>
                    <div class="rounded-full bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Game Management Section -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex h-full flex-col p-6">
                <!-- Add Game Form -->
                <div class="mb-6 rounded-lg border border-neutral-200 bg-neutral-50 p-6 dark:border-neutral-700 dark:bg-neutral-900/50">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Add a Game</h2>
                        <p class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                            Latest entry: {{ optional($games->first())->title ?? 'N/A' }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('games.store') }}" class="grid gap-4 md:grid-cols-3">
                        @csrf
                        <div class="md:col-span-1">
                            <label for="title" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Title</label>
                            <input
                                id="title"
                                name="title"
                                type="text"
                                value="{{ old('title') }}"
                                required
                                placeholder="e.g. Stardust Odyssey"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-1">
                            <label for="developer" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Developer</label>
                            <input
                                id="developer"
                                name="developer"
                                type="text"
                                value="{{ old('developer') }}"
                                required
                                placeholder="e.g. NovaForge"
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
                                required
                                placeholder="{{ date('Y') }}"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-1">
                            <label for="genre" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Genre</label>
                            <input
                                id="genre"
                                name="genre"
                                type="text"
                                value="{{ old('genre') }}"
                                placeholder="e.g. Action RPG"
                                class="w-full rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                        </div>
                        <div class="md:col-span-1">
                            <label for="platform_id" class="mb-2 block text-sm font-medium text-neutral-700 dark:text-neutral-300">Platform</label>
                            <select
                                id="platform_id"
                                name="platform_id"
                                class="w-full appearance-none rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                            >
                                <option value="">Unassigned</option>
                                @foreach ($platforms as $platform)
                                    <option value="{{ $platform->id }}" @selected(old('platform_id') == $platform->id)>{{ $platform->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-3">
                            <button type="submit" class="w-full rounded-lg bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/20 md:w-auto">
                                Save Game
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Game List Table -->
                <div class="flex-1 overflow-auto">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Games</h2>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            Showing {{ $games->count() }} records
                        </p>
                    </div>
                    @if ($games->isEmpty())
                        <div class="rounded-lg border border-dashed border-neutral-300 bg-neutral-50 px-4 py-10 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:bg-neutral-900/40 dark:text-neutral-400">
                            No games yet. Add your first title to populate the dashboard.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-full">
                                <thead>
                                    <tr class="border-b border-neutral-200 bg-neutral-50 text-xs uppercase tracking-wide text-neutral-600 dark:border-neutral-700 dark:bg-neutral-900/50 dark:text-neutral-400">
                                        <th class="px-4 py-3 text-left">#</th>
                                        <th class="px-4 py-3 text-left">Game</th>
                                        <th class="px-4 py-3 text-left">Developer</th>
                                        <th class="px-4 py-3 text-left">Release</th>
                                        <th class="px-4 py-3 text-left">Genre</th>
                                        <th class="px-4 py-3 text-left">Platform</th>
                                        <th class="px-4 py-3 text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-800">
                                    @foreach ($games as $game)
                                        <tr
                                            class="transition-colors hover:bg-neutral-50 dark:hover:bg-neutral-800/40"
                                            x-data="{ editOpen: false }"
                                        >
                                            <td class="px-4 py-4 text-sm text-neutral-500 dark:text-neutral-400">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-4">
                                                <p class="text-sm font-semibold text-neutral-900 dark:text-neutral-50">{{ $game->title }}</p>
                                                <p class="text-xs text-neutral-500 dark:text-neutral-400">ID: {{ $game->id }}</p>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">{{ $game->developer }}</td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">{{ $game->release_date }}</td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">{{ $game->genre ?? '—' }}</td>
                                            <td class="px-4 py-4 text-sm text-neutral-700 dark:text-neutral-200">
                                                {{ $game->platform?->name ?? 'Unassigned' }}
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
                                                    <form method="POST" action="{{ route('games.destroy', $game) }}" onsubmit="return confirm('Delete {{ $game->title }}?');" class="w-full md:w-auto">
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
                                                        class="w-full max-w-2xl rounded-xl border border-neutral-200 bg-white shadow-2xl dark:border-neutral-700 dark:bg-neutral-900"
                                                    >
                                                        <div class="flex items-center justify-between border-b border-neutral-200 px-6 py-4 dark:border-neutral-800">
                                                            <div>
                                                                <p class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Edit Game</p>
                                                                <h3 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">{{ $game->title }}</h3>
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
                                                        <form method="POST" action="{{ route('games.update', $game) }}" class="space-y-4 px-6 py-5">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="grid gap-4 md:grid-cols-2">
                                                                <div>
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Title</label>
                                                                    <input
                                                                        type="text"
                                                                        name="title"
                                                                        value="{{ old('title', $game->title) }}"
                                                                        required
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Developer</label>
                                                                    <input
                                                                        type="text"
                                                                        name="developer"
                                                                        value="{{ old('developer', $game->developer) }}"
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
                                                                        value="{{ old('release_date', $game->release_date) }}"
                                                                        required
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                                <div>
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Genre</label>
                                                                    <input
                                                                        type="text"
                                                                        name="genre"
                                                                        value="{{ old('genre', $game->genre) }}"
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                </div>
                                                                <div class="md:col-span-2">
                                                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Platform</label>
                                                                    <select
                                                                        name="platform_id"
                                                                        class="w-full rounded border border-neutral-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-neutral-600 dark:bg-neutral-800 dark:text-neutral-100"
                                                                    >
                                                                        <option value="">Unassigned</option>
                                                                        @foreach ($platforms as $platform)
                                                                            <option value="{{ $platform->id }}" @selected(old('platform_id', $game->platform_id) == $platform->id)>{{ $platform->name }}</option>
                                                                        @endforeach
                                                                    </select>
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
                                                                    Update Game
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
