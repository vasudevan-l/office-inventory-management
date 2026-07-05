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
        Schema::create('cabins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('floor_id')->constrained()->onDelete('cascade');
            $table->string('cabin_number');
            $table->integer('capacity_seats');
            $table->boolean('is_furnished')->default(false);
            $table->boolean('has_meeting_room')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->decimal('monthly_rent', 10, 2);
            $table->enum('status', ['Available', 'Reserved', 'Occupied', 'Maintenance'])->default('Available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabins');
    }
};
