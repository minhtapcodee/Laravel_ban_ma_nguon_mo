<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('keyword', function (Blueprint $table) {
            $table->id();
            $table->string('keyword')->index(); // Từ khóa tìm kiếm
            $table->unsignedInteger('search_count')->default(1); // Số lần tìm kiếm
            $table->timestamps();
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keyword');
    }
};
