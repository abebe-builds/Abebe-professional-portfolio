<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('summary', 500);
            $table->string('context')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('layer_focus', 40)->nullable();
            $table->text('problem')->nullable();
            $table->text('architecture')->nullable();
            $table->text('challenge')->nullable();
            $table->text('outcome')->nullable();
            $table->json('stack')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('live_url')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
