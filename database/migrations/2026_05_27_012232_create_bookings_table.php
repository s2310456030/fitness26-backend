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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Teilnehmer:in
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Gebuchter konkreter Termin
            $table->foreignId('course_session_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('status')->default('booked');
            $table->timestamp('booked_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'course_session_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
