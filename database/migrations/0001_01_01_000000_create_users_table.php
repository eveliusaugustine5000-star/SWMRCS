<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Jina la kawaida
            $table->string('name', 150);
            $table->string('email', 100)->nullable()->unique();
            
           
            $table->string('phone_number', 20)->unique();
            
            $table->string('password');
            $table->rememberToken();
            $table->timestamp('email_verified_at')->nullable();
            
            $table->enum('role', ['customer', 'manager', 'administrator'])
                  ->default('customer');
            
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');
            
            $table->string('profile_image')->nullable();
            $table->timestamp('last_login')->nullable();
            
            // Password control fields
            $table->boolean('must_change_password')->default(true);
            $table->timestamp('password_changed_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('email');
            $table->index('role');
            $table->index('status');
            $table->index('phone_number');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};