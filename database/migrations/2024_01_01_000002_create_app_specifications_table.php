<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_specifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('app_id')->constrained()->onDelete('cascade');
            $table->string('key'); // e.g., 'bundle_id', 'target_sdk', 'api_key'
            $table->text('value');
            $table->string('type')->default('text'); // text, number, boolean, json
            $table->text('description')->nullable();
            $table->boolean('is_sensitive')->default(false); // for API keys, passwords, etc.
            $table->timestamps();
            
            $table->unique(['app_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_specifications');
    }
};
