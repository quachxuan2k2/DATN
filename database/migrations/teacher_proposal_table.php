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
        Schema::create('teacher_proposal', function (Blueprint $table) {
            $table->id('exam_id'); // Primary key
            $table->foreignId('user_id')->nullable() // Foreign key reference to users table
                ->constrained('users', 'id') // Assuming 'id' is the primary key in users table
                ->onDelete('cascade'); 
            $table->foreignId('proposal_id')->nullable() // Foreign key reference to proposals table
                ->constrained('proposals', 'proposal_id') // Assuming 'proposal_id' is the primary key in proposals table
                ->onDelete('cascade'); 
            $table->timestamps(); // Timestamps (created_at, updated_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_proposal'); // Ensure the correct table name
    }
};
