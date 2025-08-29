<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {Schema::create('proposals', function (Blueprint $table) {
        $table->id('proposal_id'); // Primary key (BIGINT)
        $table->string('plan_code', 10); // Academic year
        $table->string('academic_year', 10); // Academic year
        $table->string('semester', 10); // Semester
        $table->date('start_date')->nullable(); // Start date
        $table->date('end_date')->nullable(); // End date
        $table->longText('content'); // Content
        $table->enum('status', allowed: ['in_progress', 'pending_approval', 'approved', 'rejected'])->default('in_progress'); 
        $table->Integer('is_created_by_admin')->default(0); // Content
        $table->timestamps(); // Timestamps (created_at, updated_at)
    
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};