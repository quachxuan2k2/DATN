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
        Schema::create('computer_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('address')->nullable();
            $table->longText('description')->nullable();
            $table->integer('quanlity')->nullable();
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
        Schema::dropIfExists('computer_rooms');
    }
};