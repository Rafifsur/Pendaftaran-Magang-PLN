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
        Schema::create('admin_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->string('action'); // 'login', 'approve_application', 'reject_application', 'create_admin', etc.
            $table->string('target_type')->nullable(); // 'App\Models\Pendaftaran', 'App\Models\User', etc.
            $table->unsignedBigInteger('target_id')->nullable(); // ID of the target model
            $table->json('old_data')->nullable(); // Before change
            $table->json('new_data')->nullable(); // After change
            $table->text('description')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['admin_id', 'created_at']);
            $table->index(['action']);
            $table->index(['target_type', 'target_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_activities');
    }
};
