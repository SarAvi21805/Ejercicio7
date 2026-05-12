<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_award', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();
            $table->foreignId('award_id')->constrained()->cascadeOnDelete();
            $table->string('nominated_work')->nullable();
            $table->boolean('won')->default(true);
            $table->date('awarded_at')->nullable();
            $table->timestamps();

            $table->unique(['group_id', 'award_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_award');
    }
};
