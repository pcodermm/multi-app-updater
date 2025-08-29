<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UpdateController extends Controller
{
    public function getSelfUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'package_name' => 'required|string',
            'version_code' => 'required|integer',
        ]);

        $packageName = $request->input('package_name');
        $clientVersionCode = $request->input('version_code');

        $app = App::where('package_name', $packageName)
            ->active()
            ->first();

        if (!$app) {
            return response()->json([
                'status' => false,
                'message' => 'App not found or inactive',
            ], 404);
        }

        // Check if app is in maintenance mode
        if ($app->maintenance_mode) {
            return response()->json([
                'status' => true,
                'title' => 'Maintenance Mode',
                'message' => 'The app is currently under maintenance. Please try again later.',
                'downloadlink' => null,
                'versioncode' => $clientVersionCode,
                'force' => false,
                'shouldShowInfo' => true,
                'maintenanceMode' => true,
            ]);
        }

        // Check if update is needed
        if (!$app->needsUpdate($clientVersionCode)) {
            return response()->json([
                'status' => true,
                'title' => 'Up to Date',
                'message' => 'Your app is already up to date.',
                'downloadlink' => null,
                'versioncode' => $clientVersionCode,
                'force' => false,
                'shouldShowInfo' => false,
                'maintenanceMode' => false,
            ]);
        }

        // Get update information
        $updateInfo = $app->getUpdateInfo($clientVersionCode);
        
        if (!$updateInfo) {
            return response()->json([
                'status' => false,
                'message' => 'No update information available',
            ], 404);
        }

        return response()->json($updateInfo);
    }

    public function getAppInfo(Request $request): JsonResponse
    {
        $request->validate([
            'package_name' => 'required|string',
        ]);

        $packageName = $request->input('package_name');

        $app = App::where('package_name', $packageName)
            ->active()
            ->with(['specifications.public'])
            ->first();

        if (!$app) {
            return response()->json([
                'status' => false,
                'message' => 'App not found or inactive',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'app' => [
                'id' => $app->id,
                'name' => $app->name,
                'package_name' => $app->package_name,
                'icon' => $app->icon,
                'platform' => $app->platform,
                'current_version' => $app->current_version,
                'current_version_code' => $app->current_version_code,
                'description' => $app->description,
                'specifications' => $app->specifications->map(function ($spec) {
                    return [
                        'key' => $spec->key,
                        'value' => $spec->display_value,
                        'type' => $spec->type,
                        'description' => $spec->description,
                    ];
                }),
            ],
        ]);
    }
}
