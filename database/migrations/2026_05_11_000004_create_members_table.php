<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('agency_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('stage_name', 120);
            $table->string('real_name', 160);
            $table->date('birth_date')->nullable();
            $table->string('nationality', 80);
            $table->date('debut_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['stage_name', 'nationality']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
