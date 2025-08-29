<x-layouts.app :title="__('App Details')">
<div class="space-y-6">
    <!-- Header -->
    <div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-neutral-700 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">
        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white/40 to-transparent"></div>
        <div class="relative px-6 py-6 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $app->icon ?: asset('images/app-placeholder.svg') }}" onerror="this.onerror=null;this.src='{{ asset('images/app-placeholder.svg') }}';" class="w-12 h-12 rounded bg-white/20 p-1 shadow" alt="Icon">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-white">{{ $app->name }}</h2>
                        <p class="text-white/80 text-sm">{{ $app->package_name }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.apps.index') }}" class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-blue-700 px-4 py-2 rounded-md text-sm font-semibold shadow">Back to list</a>
                    <a href="{{ route('admin.apps.edit', $app) }}" class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-blue-700 px-4 py-2 rounded-md text-sm font-semibold shadow">Edit</a>
                </div>
            </div>
        </div>
    </div>
    <!-- App Header -->
    <div class="bg-white dark:bg-neutral-800 shadow rounded-lg border border-gray-200 dark:border-neutral-700">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <img src="{{ $app->icon ?: asset('images/app-placeholder.svg') }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/app-placeholder.svg') }}';"
                         alt="{{ $app->name }}" class="w-16 h-16 rounded-lg bg-gray-200 dark:bg-neutral-700">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $app->name }}</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $app->package_name }}</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.apps.edit', $app) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Edit App
                    </a>
                    <form action="{{ route('admin.apps.destroy', $app) }}" method="POST" class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this app?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Delete App
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gray-50 dark:bg-neutral-700 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Platform</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ ucfirst($app->platform) }}</dd>
                </div>
                <div class="bg-gray-50 dark:bg-neutral-700 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Current Version</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $app->current_version }}</dd>
                </div>
                <div class="bg-gray-50 dark:bg-neutral-700 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Version Code</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $app->current_version_code }}</dd>
                </div>
            </div>

            @if($app->description)
                <div class="bg-gray-50 dark:bg-neutral-700 p-4 rounded-lg">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-300">Description</dt>
                    <dd class="mt-1 text-gray-900 dark:text-white">{{ $app->description }}</dd>
                </div>
            @endif

            <div class="flex items-center space-x-6 mt-4">
                <span class="flex items-center text-gray-700 dark:text-gray-300">
                    <span class="w-3 h-3 rounded-full {{ $app->is_active ? 'bg-green-400' : 'bg-red-400' }} mr-2"></span>
                    {{ $app->is_active ? 'Active' : 'Inactive' }}
                </span>
                @if($app->maintenance_mode)
                    <span class="flex items-center text-gray-700 dark:text-gray-300">
                        <span class="w-3 h-3 rounded-full bg-red-400 mr-2"></span>
                        Maintenance Mode
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Versions Management -->
    <div class="bg-white dark:bg-neutral-800 shadow rounded-lg border border-gray-200 dark:border-neutral-700">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Versions</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Release history and downloadable builds.</p>
                </div>
                <button onclick="document.getElementById('addVersionModal').classList.remove('hidden')" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Add New Version
                </button>
            </div>

            @if($app->versions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                        <thead class="bg-gray-50 dark:bg-neutral-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Version</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Release Notes</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Download Link</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Force Update</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Released</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-neutral-800 divide-y divide-gray-200 dark:divide-neutral-700">
                            @foreach($app->versions->sortByDesc('version_code') as $version)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $version->version }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $version->version_code }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">{{ Str::limit($version->release_notes, 50) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                                        @if($version->download_link)
                                            <a href="{{ $version->download_link }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">View</a>
                                        @else
                                            <span class="text-gray-400 dark:text-neutral-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($version->force_update)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300">Yes</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-neutral-700 text-gray-800 dark:text-gray-200">No</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($version->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-neutral-700 text-gray-800 dark:text-gray-200">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $version->released_at?->format('M d, Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No versions available.</p>
            @endif
        </div>
    </div>

    <!-- Specifications Management -->
    <div class="bg-white dark:bg-neutral-800 shadow rounded-lg border border-gray-200 dark:border-neutral-700">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Custom Specifications</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Key-value metadata for your app.</p>
                </div>
                <button onclick="document.getElementById('addSpecModal').classList.remove('hidden')" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Add Specification
                </button>
            </div>

            @if($app->specifications->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($app->specifications as $spec)
                        <div class="border border-gray-200 dark:border-neutral-700 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="text-sm font-medium text-gray-900 dark:text-white">{{ $spec->key }}</h4>
                                <form action="{{ route('admin.apps.specifications.destroy', [$app, $spec]) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Remove this specification?')"
                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">{{ $spec->display_value }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $spec->type }}</p>
                            @if($spec->description)
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $spec->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No specifications available.</p>
            @endif
        </div>
    </div>
</div>

<!-- Add Version Modal -->
<div id="addVersionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Version</h3>
            <form action="{{ route('admin.apps.versions.store', $app) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="version" class="block text-sm font-medium text-gray-700">Version</label>
                        <input type="text" name="version" id="version" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="version_code" class="block text-sm font-medium text-gray-700">Version Code</label>
                        <input type="number" name="version_code" id="version_code" required min="1"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="release_notes" class="block text-sm font-medium text-gray-700">Release Notes</label>
                        <textarea name="release_notes" id="release_notes" rows="3"
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                    </div>
                    <div>
                        <label for="download_link" class="block text-sm font-medium text-gray-700">Download Link</label>
                        <input type="url" name="download_link" id="download_link"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="force_update" id="force_update" value="1"
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="force_update" class="ml-2 block text-sm text-gray-900">Force Update</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="document.getElementById('addVersionModal').classList.add('hidden')"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Add Version
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Specification Modal -->
<div id="addSpecModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add Specification</h3>
            <form action="{{ route('admin.apps.specifications.store', $app) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="spec_key" class="block text-sm font-medium text-gray-700">Key</label>
                        <input type="text" name="key" id="spec_key" required placeholder="e.g., bundle_id, target_sdk"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="spec_value" class="block text-sm font-medium text-gray-700">Value</label>
                        <input type="text" name="value" id="spec_value" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="spec_type" class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="type" id="spec_type" required
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="text">Text</option>
                            <option value="number">Number</option>
                            <option value="boolean">Boolean</option>
                            <option value="json">JSON</option>
                        </select>
                    </div>
                    <div>
                        <label for="spec_description" class="block text-sm font-medium text-gray-700">Description</label>
                        <input type="text" name="description" id="spec_description"
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_sensitive" id="is_sensitive" value="1"
                               class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                        <label for="is_sensitive" class="ml-2 block text-sm text-gray-900">Sensitive (hide value)</label>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="document.getElementById('addSpecModal').classList.add('hidden')"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md text-sm font-medium">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Add Specification
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>
