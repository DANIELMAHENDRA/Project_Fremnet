<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade');
            $table->string('action', 100);         // upload, delete, update, login, logout
            $table->string('model_type', 100)->nullable(); // App\Models\Photo, dll
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable(); // nilai sebelum diubah
            $table->json('new_values')->nullable(); // nilai sesudah diubah
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index(['admin_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
