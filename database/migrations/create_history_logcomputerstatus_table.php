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
        Schema::create('history_statuses', function (Blueprint $table) {
            $table->id();
            $table->longText('change');
            $table->longText('description');
            $table->string('username');
            $table->timestamps();
            $table->softDeletes();
            // Khóa ngoại tham chiếu đến bảng computerrooms
            $table->foreignId('computer_id')
                ->constrained('computers') // Tham chiếu đến id của bảng computerrooms
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_statuses');
    }
};
