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
        Schema::create('computers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->dateTime('date')->nullable();
            $table->string('cpu')->nullable();
            $table->string('main')->nullable();
            $table->string('ram')->nullable();
            $table->string('ssd')->nullable();
            $table->string('vga')->nullable();
            // Add foreign key for author_id
            $table->foreignId('author_id')
                ->constrained('users')
                ->onDelete('cascade');       
            $table->foreignId('room_id')
                ->constrained('computer_rooms');
            $table->timestamps();
            $table->softDeletes();
        });
          
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
};