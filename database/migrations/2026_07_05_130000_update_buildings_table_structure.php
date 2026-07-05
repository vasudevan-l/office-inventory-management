<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropColumn('address');
            $table->string('door_number');
            $table->string('street_name');
            $table->string('city')->index();
            $table->string('state');
            $table->string('pincode');
            $table->json('images')->nullable();
            $table->string('status')->default('Available');
        });
    }

    public function down(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropColumn(['door_number', 'street_name', 'city', 'state', 'pincode', 'images', 'status']);
            $table->string('address');
        });
    }
};
