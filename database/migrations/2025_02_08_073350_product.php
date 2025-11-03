<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->string('UserID');
            $table->string('title'); // Tiêu đề
            $table->string('cover_image'); // Ảnh bìa chính
            $table->json('extra_images')->nullable(); // Ảnh phụ (mảng)
            $table->string('category'); // Danh mục
            $table->string('type'); // Thể loại
            $table->string('demo')->nullable(); // demo
            $table->string('link')->nullable(); // Link
            $table->integer('price')->nullable(); // Giá tiền
            $table->text('short_description')->nullable(); // Mô tả tóm tắt
            $table->text('commitment')->nullable(); // Cam kết
            $table->text('detailed_description')->nullable(); // Mô tả chi tiết
            $table->text('installation_guide')->nullable(); // Hướng dẫn cài đặt
            $table->integer('downloads')->default(0);
            $table->integer('views')->default(0);
            $table->integer('rating_count')->default(0);
            $table->json('reviews')->nullable(); // Mảng JSON chứa đánh giá
            $table->enum('status', ['active', 'pending', 'cancel'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
// php artisan migrate:rollback --step=1
