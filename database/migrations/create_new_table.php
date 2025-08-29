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
        Schema::create('infomations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description', 1000)->nullable();
            $table->string('slug')->unique();
            $table->longText('content');
            $table->integer(column: 'view')->nullable();
            $table->string(column: 'type');
            $table->string(column: 'cover_path')->nullable(); 
            $table->boolean(column: 'is_pinned')->default(value: 0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table(table: 'infomations', callback: function (Blueprint $table) {
            $table->foreignId(column: 'author_id')
                ->references(column: 'id')
                ->on(table: 'users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('infomations');
    }
};