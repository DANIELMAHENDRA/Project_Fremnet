<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->foreignId('admin_id')->constrained('admins')->onDelete('restrict');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('file_path');           // path foto original HD
            $table->string('thumb_path');          // path thumbnail kecil
            $table->string('medium_path');         // path ukuran medium
            $table->string('original_name');       // nama file asli dari upload
            $table->unsignedBigInteger('file_size'); // ukuran file dalam bytes
            $table->string('mime_type', 50);       // image/jpeg, image/png, dll
            $table->unsignedInteger('width');      // lebar foto (pixel)
            $table->unsignedInteger('height');     // tinggi foto (pixel)
            $table->boolean('is_published')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->timestamps();

            // index untuk query yang sering dipakai
            $table->index(['is_published', 'created_at']);
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
