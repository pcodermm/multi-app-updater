<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class App extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'package_name',
        'icon',
        'platform',
        'current_version',
        'current_version_code',
        'description',
        'is_active',
        'maintenance_mode',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'maintenance_mode' => 'boolean',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(AppVersion::class);
    }

    public function specifications(): HasMany
    {
        return $this->hasMany(AppSpecification::class);
    }

    public function latestVersion()
    {
        return $this->versions()
            ->where('is_active', true)
            ->orderBy('version_code', 'desc')
            ->first();
    }

    public function needsUpdate(int $clientVersionCode): bool
    {
        return $this->current_version_code > $clientVersionCode;
    }

    public function getUpdateInfo(int $clientVersionCode): ?array
    {
        if (!$this->needsUpdate($clientVersionCode)) {
            return null;
        }

        $latestVersion = $this->latestVersion();
        if (!$latestVersion) {
            return null;
        }

        return [
            'status' => true,
            'title' => "Update Available - {$this->name}",
            'message' => $latestVersion->release_notes ?? "A new version of {$this->name} is available.",
            'downloadlink' => $latestVersion->download_link,
            'versioncode' => $latestVersion->version_code,
            'force' => $latestVersion->force_update,
            'shouldShowInfo' => true,
            'maintenanceMode' => $this->maintenance_mode,
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByPlatform($query, string $platform)
    {
        return $query->where('platform', $platform);
    }
}
