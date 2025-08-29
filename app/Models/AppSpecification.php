<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppSpecification extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_id',
        'key',
        'value',
        'type',
        'description',
        'is_sensitive',
    ];

    protected $casts = [
        'is_sensitive' => 'boolean',
    ];

    protected $hidden = [
        'is_sensitive',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function getDisplayValueAttribute()
    {
        if ($this->is_sensitive) {
            return str_repeat('*', min(strlen($this->value), 8));
        }
        return $this->value;
    }

    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    public function scopePublic($query)
    {
        return $query->where('is_sensitive', false);
    }
}
