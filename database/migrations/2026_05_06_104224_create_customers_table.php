<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {

            // custom string ID (NOT auto increment)
            $table->string('customer_id')->primary();

            // link to users table (users.id)
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->index();

            // customer info
            $table->string('full_name');
            
            $table->string('phone')->unique();  // Lazima ijazwe, hakuna duplicate
            
            $table->string('email')->nullable()->unique();  // Inaruhusu NULL, lakini kama ipo lazima iwe unique
            
            $table->string('address')->nullable();
            
            $table->string('house_number')->nullable();

            $table->string('passport_photo')->nullable();
            
            $table->string('document_file')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};