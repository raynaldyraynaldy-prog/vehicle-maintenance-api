<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('vehicle_type', 20);
            $table->string('brand', 100);
            $table->string('model', 100)->nullable();
            $table->string('license_plate', 20);
            $table->unsignedSmallInteger('production_year')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'license_plate']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
