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
        Schema::create('exam_sets', function (Blueprint $table) {
            $table->id('exam_set_id'); // Primary key
            $table->string('exam_set_name')->nullable(); 
            $table->integer('exam_quantity'); // Number of exams
            $table->longText('description')->nullable(); // Description (can be null)
            $table->enum('status', ['in_progress', 'pending_approval', 'approved', 'rejected'])->default('in_progress'); 
            $table->bigInteger('major_id')->nullable(); // Major
            $table->bigInteger('department_id')->nullable(); // Major
            $table->bigInteger('creator_id')->nullable(); // Major
            $table->foreignId('course_id')->nullable()->constrained('courses','course_id')->onDelete('cascade'); // Foreign key to courses
           
            $table->foreignId('proposal_id')->nullable()->nullable()->constrained('proposals', 'proposal_id')->onDelete('cascade'); // Foreign key to proposals
            // Status
            $table->timestamps(); // Timestamps (created_at, updated_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_sets');
    }
};
