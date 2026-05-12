<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_companies', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->string('country', 80);
            $table->string('specialty', 120)->nullable();
            $table->date('founded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_companies');
    }
};
