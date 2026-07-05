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
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('client_email');
            $table->integer('seats_needed');
            $table->decimal('budget', 10, 2);
            $table->foreignId('preferred_building_id')->nullable()->constrained('buildings')->onDelete('set null');
            $table->boolean('needs_meeting_room')->default(false);
            $table->boolean('needs_parking')->default(false);
            $table->boolean('needs_furnished')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requirements');
    }
};
