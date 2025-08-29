<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('specializations', function (Blueprint $table) {
            $table->id('specialization_id');
            $table->string('specialization_name', 100);
            $table->unsignedBigInteger('major_id'); // Khai báo major_id là khóa ngoại
            $table->timestamps();
        
            // Khai báo foreign key
            $table->foreign('major_id')
                ->references('major_id') // Tham chiếu tới cột major_id
                ->on('majors') // Bảng majors
                ->onDelete('cascade'); // Tùy chọn: Xóa dữ liệu liên quan nếu khóa ngoại bị xóa
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specializations');
    }
}; 