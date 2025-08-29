<x-layouts.app :title="__('Apps Management')">
    <!-- Header -->
    <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-neutral-700 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white/40 to-transparent"></div>
        <div class="relative px-6 py-8 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white">Apps Management</h2>
                    <p class="text-white/80 mt-1">Create, edit and manage all your applications and their updates.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.apps.create') }}" 
                       class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-blue-700 px-4 py-2 rounded-md text-sm font-semibold shadow">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        New App
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Body -->
    <div class="mt-6 bg-white dark:bg-neutral-800 shadow rounded-xl border border-gray-200 dark:border-neutral-700">
    <div class="px-4 py-5 sm:p-6">
        <div class="mb-4 flex items-center gap-3">
            <div class="relative flex-1 max-w-md">
                <input type="text" placeholder="Search apps..." class="w-full rounded-md border border-gray-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 px-3 py-2 text-sm text-gray-700 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500" oninput="filterApps(this.value)">
                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
            </div>
        </div>

        @if($apps->count() > 0)
            <div id="appsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($apps as $app)
                    <div class="app-card group bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 rounded-xl shadow-sm hover:shadow-md transition-all">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <img src="{{ $app->icon ?: asset('images/app-placeholder.svg') }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/app-placeholder.svg') }}';"
                                     alt="{{ $app->name }}" class="w-12 h-12 rounded-lg bg-gray-200 dark:bg-neutral-700 shadow-sm">
                                <div class="flex space-x-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $app->platform === 'android' ? 'bg-green-100 text-green-800' : 
                                           ($app->platform === 'ios' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($app->platform) }}
                                    </span>
                                    @if($app->maintenance_mode)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Maintenance
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1 group-hover:text-blue-600 transition-colors">{{ $app->name }}</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $app->package_name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Version {{ $app->current_version }} ({{ $app->current_version_code }})</p>
                            <div class="mt-2 text-[11px] uppercase tracking-wide text-gray-400">Created {{ $app->created_at->diffForHumans() }}</div>

                            @if($app->description)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-3 mb-4 line-clamp-2">{{ $app->description }}</p>
                            @endif

                            <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mb-4">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full {{ $app->is_active ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                    {{ $app->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="text-gray-400">ID: {{ $app->id }}</span>
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('admin.apps.show', $app) }}" 
                                   class="flex-1 bg-gray-100 dark:bg-neutral-700 hover:bg-gray-200 dark:hover:bg-neutral-600 text-gray-700 dark:text-gray-200 px-3 py-2 rounded-md text-sm font-medium text-center">
                                    View Details
                                </a>
                                <a href="{{ route('admin.apps.edit', $app) }}" 
                                   class="flex-1 bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/40 text-blue-700 dark:text-blue-200 px-3 py-2 rounded-md text-sm font-medium text-center">
                                    Edit
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No apps</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating your first app.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.apps.create') }}" 
                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Add New App
                    </a>
                </div>
            </div>
        @endif
    </div>
    </div>
    <script>
        function filterApps(query) {
            const q = (query || '').toLowerCase();
            const cards = document.querySelectorAll('#appsGrid .app-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(q) ? '' : 'none';
            });
        }
    </script>
</x-layouts.app>
