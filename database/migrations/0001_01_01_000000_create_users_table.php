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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('avatar')->default('/assets/img/user.png');
            $table->string('fullname');
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            $table->json('followers')->nullable();       // Người theo dõi
            $table->json('following')->nullable();       // Người đang theo dõi
            $table->integer('follow_total')->default(0); // Tổng số follow

            $table->integer('product_upload')->default(0);
            $table->integer('product_sell')->default(0);
            $table->json('product_saved')->nullable();          // JSON lưu danh sách sản phẩm đã lưu
            $table->integer('product_saved_total')->default(0); // Tổng số sản phẩm đã lưu

            $table->tinyInteger('verify')->default(0); // 0 = chưa xác minh, 1 = xác minh tài khoản, 2 = xác minh doanh nghiệp

            $table->integer('income')->default(0);
            $table->integer('transaction')->default(0);
            $table->integer('balance')->default(0);

            $table->enum('role', ['member', 'admin'])->default('admin');
            $table->enum('status', ['active', 'lock'])->default('active');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
