<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\AppVersion;
use App\Models\AppSpecification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppController extends Controller
{
    public function index(): View
    {
        $apps = App::with(['specifications'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.apps.index', compact('apps'));
    }

    public function create(): View
    {
        return view('admin.apps.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'package_name' => 'required|string|max:255|unique:apps',
            'icon_url' => 'nullable|url|max:2048',
            'icon_file' => 'nullable|image|max:2048',
            'platform' => 'required|in:android,ios,web',
            'current_version' => 'required|string|max:255',
            'current_version_code' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        // Resolve icon from upload or URL
        $iconPath = null;
        if ($request->hasFile('icon_file')) {
            $storedPath = $request->file('icon_file')->store('app-icons', 'public');
            $iconPath = \Illuminate\Support\Facades\Storage::url($storedPath);
        } elseif (!empty($validated['icon_url'])) {
            $iconPath = $validated['icon_url'];
        }

        $app = App::create([
            'name' => $validated['name'],
            'package_name' => $validated['package_name'],
            'icon' => $iconPath,
            'platform' => $validated['platform'],
            'current_version' => $validated['current_version'],
            'current_version_code' => $validated['current_version_code'],
            'description' => $validated['description'] ?? null,
            'is_active' => (bool)($validated['is_active'] ?? false),
            'maintenance_mode' => (bool)($validated['maintenance_mode'] ?? false),
        ]);

        // Create initial version
        AppVersion::create([
            'app_id' => $app->id,
            'version' => $validated['current_version'],
            'version_code' => $validated['current_version_code'],
            'release_notes' => 'Initial release',
            'is_active' => true,
            'released_at' => now(),
        ]);

        return redirect()->route('admin.apps.index')
            ->with('success', 'App created successfully!');
    }

    public function show(App $app): View
    {
        $app->load(['versions', 'specifications']);
        return view('admin.apps.show', compact('app'));
    }

    public function edit(App $app): View
    {
        $app->load(['versions', 'specifications']);
        return view('admin.apps.edit', compact('app'));
    }

    public function update(Request $request, App $app): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'package_name' => 'required|string|max:255|unique:apps,package_name,' . $app->id,
            'icon_url' => 'nullable|url|max:2048',
            'icon_file' => 'nullable|image|max:2048',
            'platform' => 'required|in:android,ios,web',
            'current_version' => 'required|string|max:255',
            'current_version_code' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        // Resolve icon from upload or URL (file takes precedence)
        $iconPath = $app->icon;
        if ($request->hasFile('icon_file')) {
            $storedPath = $request->file('icon_file')->store('app-icons', 'public');
            $iconPath = \Illuminate\Support\Facades\Storage::url($storedPath);
        } elseif (!empty($validated['icon_url'])) {
            $iconPath = $validated['icon_url'];
        }

        $app->update([
            'name' => $validated['name'],
            'package_name' => $validated['package_name'],
            'icon' => $iconPath,
            'platform' => $validated['platform'],
            'current_version' => $validated['current_version'],
            'current_version_code' => $validated['current_version_code'],
            'description' => $validated['description'] ?? null,
            'is_active' => (bool)($validated['is_active'] ?? false),
            'maintenance_mode' => (bool)($validated['maintenance_mode'] ?? false),
        ]);

        return redirect()->route('admin.apps.index')
            ->with('success', 'App updated successfully!');
    }

    public function destroy(App $app): RedirectResponse
    {
        $app->delete();
        return redirect()->route('admin.apps.index')
            ->with('success', 'App deleted successfully!');
    }

    public function addVersion(Request $request, App $app): RedirectResponse
    {
        $validated = $request->validate([
            'version' => 'required|string|max:255',
            'version_code' => 'required|integer|min:1',
            'release_notes' => 'nullable|string',
            'download_link' => 'nullable|url|max:255',
            'force_update' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Deactivate previous versions
        $app->versions()->update(['is_active' => false]);

        // Create new version
        AppVersion::create(array_merge($validated, [
            'app_id' => $app->id,
            'released_at' => now(),
        ]));

        // Update app's current version
        $app->update([
            'current_version' => $validated['version'],
            'current_version_code' => $validated['version_code'],
        ]);

        return redirect()->route('admin.apps.show', $app)
            ->with('success', 'New version added successfully!');
    }

    public function addSpecification(Request $request, App $app): RedirectResponse
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255',
            'value' => 'required|string',
            'type' => 'required|in:text,number,boolean,json',
            'description' => 'nullable|string',
            'is_sensitive' => 'boolean',
        ]);

        $app->specifications()->updateOrCreate(
            ['key' => $validated['key']],
            $validated
        );

        return redirect()->route('admin.apps.show', $app)
            ->with('success', 'Specification added successfully!');
    }

    public function removeSpecification(App $app, AppSpecification $specification): RedirectResponse
    {
        $specification->delete();
        return redirect()->route('admin.apps.show', $app)
            ->with('success', 'Specification removed successfully!');
    }
}
