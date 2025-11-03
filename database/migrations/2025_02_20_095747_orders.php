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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('product_id');
            $table->integer('id_store'); // 🔗 Mã cửa hàng
            $table->string('download_path'); // 📂 Đường dẫn tải xuống
            $table->integer('original_price'); // 💰 Giá gốc
            $table->integer('discount_price')->default(0); // 💸 Giảm giá
            $table->integer('discount')->default(0); // 💸 Giảm giá
            $table->integer('final_price'); // 🏷️ Giá tổng sau giảm
            $table->boolean('is_reviewed')->default(false); // ⭐ Trạng thái đánh giá
            $table->tinyInteger('rating')->nullable(); // 🌟 Số sao đánh giá (1-5)
            $table->text('review_note')->nullable(); // 📝 Ghi chú đánh giá
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('orders');
    }

};
