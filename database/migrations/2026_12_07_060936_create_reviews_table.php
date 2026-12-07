<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('reviews', function (Blueprint $table) {
        $table->id();

        $table->foreignId('film_id')
            ->constrained('films');

        $table->foreignId('user_id')
            ->constrained('users');

        $table->text('message');

        $table->timestamps();

        $table->boolean('is_approved')->default(false);

        $table->softDeletes();
    });
}

public function down(): void
{
    Schema::dropIfExists('reviews');
}

   
