<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_test_bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('blood_test_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('lab_staff_id')
                ->nullable()
                ->constrained('lab_staff')
                ->nullOnDelete();

            $table->date('booking_date');

            $table->string('time_slot');

            $table->enum('status', [
                'booked',
                'completed'
            ])->default('booked');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_test_bookings');
    }
};