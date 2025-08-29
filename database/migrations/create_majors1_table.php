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
        Schema::create('majors', function (Blueprint $table) {
            $table->id('major_id'); // Khóa chính
            $table->string('major_name')->nullable(); // Tên ngành
        
            // Tạo cột department_id và khai báo khóa ngoại
            $table->unsignedBigInteger('department_id')->nullable(); // Cột khóa ngoại
        
            // Khai báo foreign key tham chiếu tới bảng departments
            $table->foreign('department_id')->nullable()
                ->references('department_id') // Tham chiếu đến cột 'department_id'
                ->on('departments') // Bảng 'departments'
                ->onDelete('cascade'); // Tùy chọn xóa cascade
        
            $table->timestamps(); // Tạo cột created_at và updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('majors');
    }
};
