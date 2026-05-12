<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('venue', 180);
            $table->string('city', 120);
            $table->string('country', 80);
            $table->dateTime('performed_at');
            $table->unsignedInteger('attendance')->default(0);
            $table->boolean('sold_out')->default(false);
            $table->timestamps();

            $table->index(['country', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concerts');
    }
};
