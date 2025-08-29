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
        Schema::create('courses', function (Blueprint $table) {
            $table->id('course_id'); // Khóa chính
            $table->string('course_code', 20)->nullable(); // Mã khóa học
            $table->string('course_name')->nullable(); // Tên khóa học
            $table->integer('course_credit')->nullable(); // Số tín chỉ (có thể null)
            
            // Tạo cột major_id
            $table->unsignedBigInteger('major_id')->nullable(); // Cột khóa ngoại
        
            // Khai báo foreign key tham chiếu tới bảng majors
            $table->foreign('major_id')->nullable()
                ->references('major_id') // Tham chiếu đến cột major_id
                ->on('majors') // Bảng majors (không có khoảng trắng)
                ->onDelete('cascade'); // Tùy chọn xóa cascade
            
            $table->timestamps(); // Tạo các cột created_at và updated_at

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};