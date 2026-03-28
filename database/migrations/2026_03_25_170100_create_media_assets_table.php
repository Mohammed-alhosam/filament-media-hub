<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_assets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->json('title')->nullable();
            $table->string('slug')->unique();
            $table->json('alt_text')->nullable();
            $table->json('caption')->nullable();
            $table->json('description')->nullable();
            $table->json('credit')->nullable();
            $table->string('type', 32)->index();
            $table->string('visibility', 32)->default('public')->index();
            $table->string('disk', 64)->default('public');
            $table->string('extension', 32)->nullable();
            $table->string('mime_type', 191)->nullable()->index();
            $table->unsignedBigInteger('size')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->json('meta')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_assets');
    }
};

