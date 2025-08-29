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
        Schema::create('status_computers', function (Blueprint $table) {
            $table->id();
            $table->string('status');   
            $table->foreignId('computer_id')
                ->constrained('computers')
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
        Schema::dropIfExists('status_computers');
    }
};