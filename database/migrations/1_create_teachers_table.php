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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('date')->nullable();
            $table->string('degree')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string(column: 'email')->nullable();
            $table->string(column: 'link_facebook')->nullable();
            $table->string('link_insta')->nullable();
            $table->longText('progress_teach')->nullable();
            $table->longText('reseach_area')->nullable();
            $table->string('cover_path')->nullable();
            $table->boolean('is_pinned')->default(0);
            $table->foreignId(column: 'position_id')->nullable()
            ->references(column: 'id')
            ->on(table: 'positions');
            // Thêm foreign key cho author_id  
            $table->timestamps();
            $table->softDeletes();
        });     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};