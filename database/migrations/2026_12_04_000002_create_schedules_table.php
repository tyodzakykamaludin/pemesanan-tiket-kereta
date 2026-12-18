<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('train_id')->constrained()->cascadeOnDelete();
            $table->string('origin');
            $table->string('destination');
            $table->dateTime('departure_at')->index();
            $table->dateTime('arrival_at');
            $table->decimal('price', 12, 2);
            $table->unsignedSmallInteger('total_seats');
            $table->unsignedSmallInteger('available_seats');
            $table->timestamps();

            $table->index(['origin', 'destination']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
