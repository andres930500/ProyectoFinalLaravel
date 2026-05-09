<?php

use App\Models\Reservation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('space_id')->constrained()->cascadeOnDelete();
            $table->string('requester_name');
            $table->string('requester_email');
            $table->string('requester_phone')->nullable();
            $table->string('team_name')->nullable();
            $table->date('reservation_date');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedInteger('attendees');
            $table->text('comments')->nullable();
            $table->string('status')->default(Reservation::STATUS_PENDING);
            $table->timestamps();

            $table->index(['space_id', 'reservation_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
