<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name');
            $table->date('started_at');
            $table->date('ended_at')->nullable();
            $table->unsignedInteger('estimated_attendance')->default(0);
            $table->timestamps();

            $table->unique(['group_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
