<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('song_member', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('song_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->enum('credit_type', ['vocal', 'rap', 'dance', 'writing', 'composition']);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->unique(['song_id', 'member_id', 'credit_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('song_member');
    }
};
