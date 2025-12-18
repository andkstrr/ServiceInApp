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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('plate_number');
            $table->foreignId('vehicle_category_id')->constrained()->cascadeOnDelete();
            $table->text('complaint');
            $table->enum('service_status', [
                'menunggu',
                'diproses',
                'menunggu_sparepart',
                'selesai',
                'diambil'
            ])->default('menunggu');
            $table->text('mechanic_note')->nullable();
            $table->string('service_code')->unique();
            $table->string('vehicle_photo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
