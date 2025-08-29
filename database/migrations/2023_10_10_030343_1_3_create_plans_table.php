<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {      
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('cover_path')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->boolean('is_pinned')->default(0);
            // Thêm foreign key cho author_id
            $table->foreignId('author_id')
                ->constrained('users') // Tham chiếu đến bảng users
                ->onDelete('cascade'); // Xóa các bản ghi liên quan khi người dùng bị xóa
        
            $table->timestamps();
            $table->softDeletes();
        });
        
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};