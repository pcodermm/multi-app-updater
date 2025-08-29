<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\App;
use App\Models\AppVersion;
use App\Models\AppSpecification;

class AppSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample Android app
        $androidApp = App::create([
            'name' => 'Sample Android App',
            'package_name' => 'com.example.androidapp',
            'icon' => 'https://via.placeholder.com/512x512/4F46E5/FFFFFF?text=Android',
            'platform' => 'android',
            'current_version' => '2.1.0',
            'current_version_code' => 210,
            'description' => 'A sample Android application for testing the updater platform.',
            'is_active' => true,
            'maintenance_mode' => false,
        ]);

        // Create versions for Android app
        AppVersion::create([
            'app_id' => $androidApp->id,
            'version' => '2.1.0',
            'version_code' => 210,
            'release_notes' => 'Bug fixes and performance improvements. Added new features for better user experience.',
            'download_link' => 'https://example.com/downloads/android-app-2.1.0.apk',
            'force_update' => false,
            'is_active' => true,
            'released_at' => now(),
        ]);

        AppVersion::create([
            'app_id' => $androidApp->id,
            'version' => '2.0.0',
            'version_code' => 200,
            'release_notes' => 'Major update with new UI design and enhanced functionality.',
            'download_link' => 'https://example.com/downloads/android-app-2.0.0.apk',
            'force_update' => false,
            'is_active' => false,
            'released_at' => now()->subDays(30),
        ]);

        // Create specifications for Android app
        AppSpecification::create([
            'app_id' => $androidApp->id,
            'key' => 'bundle_id',
            'value' => 'com.example.androidapp',
            'type' => 'text',
            'description' => 'Android Bundle ID',
            'is_sensitive' => false,
        ]);

        AppSpecification::create([
            'app_id' => $androidApp->id,
            'key' => 'target_sdk',
            'value' => '34',
            'type' => 'number',
            'description' => 'Target Android SDK version',
            'is_sensitive' => false,
        ]);

        AppSpecification::create([
            'app_id' => $androidApp->id,
            'key' => 'min_sdk',
            'value' => '21',
            'type' => 'number',
            'description' => 'Minimum Android SDK version',
            'is_sensitive' => false,
        ]);

        // Create sample iOS app
        $iosApp = App::create([
            'name' => 'Sample iOS App',
            'package_name' => 'com.example.iosapp',
            'icon' => 'https://via.placeholder.com/512x512/007AFF/FFFFFF?text=iOS',
            'platform' => 'ios',
            'current_version' => '1.5.2',
            'current_version_code' => 152,
            'description' => 'A sample iOS application for testing the updater platform.',
            'is_active' => true,
            'maintenance_mode' => false,
        ]);

        // Create versions for iOS app
        AppVersion::create([
            'app_id' => $iosApp->id,
            'version' => '1.5.2',
            'version_code' => 152,
            'release_notes' => 'Minor bug fixes and stability improvements.',
            'download_link' => 'https://apps.apple.com/app/id123456789',
            'force_update' => false,
            'is_active' => true,
            'released_at' => now(),
        ]);

        // Create specifications for iOS app
        AppSpecification::create([
            'app_id' => $iosApp->id,
            'key' => 'bundle_identifier',
            'value' => 'com.example.iosapp',
            'type' => 'text',
            'description' => 'iOS Bundle Identifier',
            'is_sensitive' => false,
        ]);

        AppSpecification::create([
            'app_id' => $iosApp->id,
            'key' => 'deployment_target',
            'value' => '13.0',
            'type' => 'text',
            'description' => 'iOS Deployment Target',
            'is_sensitive' => false,
        ]);

        // Create sample Web app
        $webApp = App::create([
            'name' => 'Sample Web App',
            'package_name' => 'com.example.webapp',
            'icon' => 'https://via.placeholder.com/512x512/10B981/FFFFFF?text=Web',
            'platform' => 'web',
            'current_version' => '3.0.1',
            'current_version_code' => 301,
            'description' => 'A sample web application for testing the updater platform.',
            'is_active' => true,
            'maintenance_mode' => false,
        ]);

        // Create versions for Web app
        AppVersion::create([
            'app_id' => $webApp->id,
            'version' => '3.0.1',
            'version_code' => 301,
            'release_notes' => 'Performance optimizations and new features.',
            'download_link' => 'https://example.com/webapp',
            'force_update' => false,
            'is_active' => true,
            'released_at' => now(),
        ]);

        // Create specifications for Web app
        AppSpecification::create([
            'app_id' => $webApp->id,
            'key' => 'api_version',
            'value' => 'v3',
            'type' => 'text',
            'description' => 'API Version',
            'is_sensitive' => false,
        ]);

        AppSpecification::create([
            'app_id' => $webApp->id,
            'key' => 'supported_browsers',
            'value' => '["Chrome", "Firefox", "Safari", "Edge"]',
            'type' => 'json',
            'description' => 'Supported web browsers',
            'is_sensitive' => false,
        ]);
    }
}
