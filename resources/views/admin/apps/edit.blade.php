<x-layouts.app :title="__('Edit App')">
<!-- Header -->
<div class="relative overflow-hidden rounded-xl border border-gray-200 dark:border-neutral-700 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-white/40 to-transparent"></div>
    <div class="relative px-6 py-6 sm:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-white">Edit App</h2>
                <p class="text-white/80 mt-1">Update app details, icon, status and metadata.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.apps.show', $app) }}" class="inline-flex items-center gap-2 bg-white/95 hover:bg-white text-blue-700 px-4 py-2 rounded-md text-sm font-semibold shadow">Back to details</a>
            </div>
        </div>
    </div>
</div>

<!-- Body -->
<div class="mt-6 bg-white dark:bg-neutral-800 shadow rounded-xl border border-gray-200 dark:border-neutral-700">
    <div class="px-4 py-5 sm:p-6">
        <div class="mb-6 grid gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">General Information</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Basic details about your application.</p>
            </div>
            <div class="hidden sm:block"></div>
        </div>

        <form action="{{ route('admin.apps.update', $app) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- App Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">App Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $app->name) }}" required
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Package Name -->
                <div>
                    <label for="package_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Package Name / Bundle ID</label>
                    <input type="text" name="package_name" id="package_name" value="{{ old('package_name', $app->package_name) }}" required
                           placeholder="com.example.app"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('package_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Platform -->
                <div>
                    <label for="platform" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Platform</label>
                    <select name="platform" id="platform" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">Select Platform</option>
                        <option value="android" {{ old('platform', $app->platform) == 'android' ? 'selected' : '' }}>Android</option>
                        <option value="ios" {{ old('platform', $app->platform) == 'ios' ? 'selected' : '' }}>iOS</option>
                        <option value="web" {{ old('platform', $app->platform) == 'web' ? 'selected' : '' }}>Web</option>
                    </select>
                    @error('platform')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Version -->
                <div>
                    <label for="current_version" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Version</label>
                    <input type="text" name="current_version" id="current_version" value="{{ old('current_version', $app->current_version) }}" required
                           placeholder="1.0.0"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('current_version')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Version Code -->
                <div>
                    <label for="current_version_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Version Code</label>
                    <input type="number" name="current_version_code" id="current_version_code" value="{{ old('current_version_code', $app->current_version_code) }}" required min="1"
                           placeholder="1"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    @error('current_version_code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icon (URL or Upload) -->
                <div class="sm:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="icon_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Icon URL (Optional)</label>
                        <input type="url" name="icon_url" id="icon_url" value="{{ old('icon_url', filter_var($app->icon, FILTER_VALIDATE_URL) ? $app->icon : '') }}"
                               placeholder="https://example.com/icon.png"
                               class="mt-1 block w-full border-gray-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        @error('icon_url')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="icon_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Upload Icon (Optional)</label>
                        <input type="file" name="icon_file" id="icon_file" accept="image/*"
                               class="mt-1 block w-full text-sm text-gray-900 dark:text-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-neutral-700 dark:file:text-gray-200">
                        @error('icon_file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <div class="mt-3 flex items-center gap-3">
                            <img src="{{ $app->icon ?: asset('images/app-placeholder.svg') }}" onerror="this.onerror=null;this.src='{{ asset('images/app-placeholder.svg') }}';" class="w-10 h-10 rounded bg-gray-200 dark:bg-neutral-700" alt="Preview">
                            <span class="text-xs text-gray-500 dark:text-gray-400">Current icon preview</span>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="sm:col-span-2">
                    <div class="flex items-center space-x-6">
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $app->is_active) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900 dark:text-gray-200">Active</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="maintenance_mode" id="maintenance_mode" value="1" {{ old('maintenance_mode', $app->maintenance_mode) ? 'checked' : '' }}
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="maintenance_mode" class="ml-2 block text-sm text-gray-900 dark:text-gray-200">Maintenance Mode</label>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3"
                              placeholder="Enter app description..."
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('description', $app->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <a href="{{ route('admin.apps.show', $app) }}" 
                   class="inline-flex items-center gap-2 bg-white dark:bg-neutral-700 dark:text-gray-200 py-2 px-4 border border-gray-300 dark:border-neutral-600 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 dark:hover:bg-neutral-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    Update App
                </button>
            </div>
        </form>
    </div>
</div>
</x-layouts.app>
