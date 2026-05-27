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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            // Trainer:in
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Schwierigkeitsgrad
            $table->foreignId('difficulty_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->integer('max_participants')->default(10);
            $table->decimal('price', 8, 2)->nullable();
            $table->text('requirements')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_public')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
