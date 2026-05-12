<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('albums', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('production_company_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('title');
            $table->enum('type', ['single', 'mini_album', 'studio_album', 'repackage', 'live']);
            $table->date('release_date');
            $table->unsignedInteger('physical_sales')->default(0);
            $table->timestamps();

            $table->unique(['group_id', 'title']);
            $table->index(['release_date', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
