<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('water_meters', function (Blueprint $table) {
            $table->id();

            // Customer reference
            $table->string('customer_id');

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers')
                ->onDelete('cascade');

            // Auto generated meter number (logic iko model)
            $table->string('meter_number')->unique();

            // Location codes
            $table->string('region_code')->default('DSM');
            $table->string('district_code')->default('ILA');

            // Status
            $table->enum('meter_status', ['active', 'inactive', 'faulty'])
                ->default('active');

            // Optional info
            $table->date('installation_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('water_meters');
    }
};
