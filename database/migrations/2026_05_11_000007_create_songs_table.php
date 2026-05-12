<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('album_id')->constrained()->cascadeOnDelete();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('production_company_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('title');
            $table->unsignedSmallInteger('track_number');
            $table->unsignedSmallInteger('duration_seconds');
            $table->boolean('is_title_track')->default(false);
            $table->string('language', 40)->default('Korean');
            $table->timestamps();

            $table->unique(['album_id', 'track_number']);
            $table->index(['group_id', 'is_title_track']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
