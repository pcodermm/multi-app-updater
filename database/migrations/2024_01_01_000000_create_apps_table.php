<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apps', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('package_name')->unique(); // Bundle ID for Android, Bundle Identifier for iOS
            $table->string('icon')->nullable();
            $table->string('platform'); // android, ios, web
            $table->string('current_version');
            $table->integer('current_version_code');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('maintenance_mode')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
