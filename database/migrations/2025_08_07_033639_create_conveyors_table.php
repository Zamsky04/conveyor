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
        Schema::create('conveyors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->string('location');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('length', 8, 2)->nullable(); // in meters
            $table->decimal('width', 8, 2)->nullable(); // in meters
            $table->decimal('speed', 8, 2)->nullable(); // in m/s
            $table->decimal('capacity', 10, 2)->nullable(); // in kg
            $table->string('material')->nullable();
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active');
            $table->date('installation_date')->nullable();
            $table->date('last_maintenance')->nullable();
            $table->text('specifications')->nullable(); // JSON or text for detailed specs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conveyors');
    }
};
