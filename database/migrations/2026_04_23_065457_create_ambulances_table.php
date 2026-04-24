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
        Schema::create('ambulances', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('contact_number');
            $table->string('emergency_number')->nullable();
            $table->text('coverage_area');
            $table->string('city');
            $table->enum('availability_status', ['available', 'busy', 'offline'])->default('available');
            $table->enum('vehicle_type', ['basic', 'advanced', 'icu', 'neonatal'])->default('basic');
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambulances');
    }
};
