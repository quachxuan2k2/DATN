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
        Schema::create('exams', function (Blueprint $table) {
            $table->id('exam_id'); // Primary key
            $table->string('exam_code'); // Exam code
            $table->string('exam_name')->nullable();
            $table->enum('status', allowed: ['in_progress', 'pending_approval', 'approved', 'rejected'])->default('in_progress'); 
            $table->string('attached_file')->nullable(); // Optional file attachment
            $table->Integer('is_used')->default(1); // Default to false
            $table->longText('comment'); // Optional comment
            $table->longText('description'); // Optional description
            $table->Integer('creator_id')->nullable(); // Default to false
            $table->date('upload_date')->nullable(); // Optional upload date
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years', 'academic_year_id')->onDelete('cascade'); // Foreign key to academic_years
            
            // Sửa tên trường để tham chiếu chính xác đến khóa chính trong exam_sets
            $table->foreignId('exam_set_id')->nullable()->constrained('exam_sets', 'exam_set_id')->onDelete('cascade'); // Foreign key to exam_sets

            $table->timestamps(); // Timestamps (created_at, updated_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams'); // Sửa lại tên bảng ở đây
    }
};
