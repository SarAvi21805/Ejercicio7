<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concert_song', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('concert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('song_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('set_order');
            $table->boolean('is_encore')->default(false);
            $table->timestamps();

            $table->unique(['concert_id', 'set_order']);
            $table->unique(['concert_id', 'song_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concert_song');
    }
};
