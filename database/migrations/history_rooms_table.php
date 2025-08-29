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
        Schema::create('history_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('change');
            $table->string('username');
            $table->string('timeat')->nullable();
            $table->dateTime('startat')->nullable();
            $table->dateTime('endsat')->nullable();
            $table->longText('description')->nullable();
            // Khóa ngoại tham chiếu đến bảng computerrooms
            $table->foreignId('room_id')
                ->constrained('computer_rooms') // Tham chiếu đến id của bảng computerrooms
                ->onDelete('cascade');
                $table->foreignId('status_id')
                ->constrained('status_rooms') // Tham chiếu đến id của bảng statusrooms
                ->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_rooms');
    }
};
