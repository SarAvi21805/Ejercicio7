<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('awards', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('organization', 160);
            $table->string('category', 160);
            $table->unsignedSmallInteger('year');
            $table->timestamps();

            $table->unique(['name', 'category', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('awards');
    }
};
