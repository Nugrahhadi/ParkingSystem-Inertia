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
        Schema::create('parking_spots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('location_id')->constrained('parking_locations')->onDelete('cascade');
            $table->string('spot_number', 10);
            $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance'])->default('available');
            $table->enum('zone_type', [
                'VIP Royal Zone',
                'Entertainment District',
                'Shopping Paradise',
                'Culinary Heaven',
                'Electric Vehicle Station',
                'Regular Parking'
            ])->default('Regular Parking');
            $table->string('sensor_id', 50)->nullable();
            $table->timestamps();
            
            $table->index(['location_id', 'status']);
            $table->index('zone_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parking_spots');
    }
};
