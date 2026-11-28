<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng lưu trữ Thông báo vận hành dùng chung cho 5 vai trò
     * và bảng lưu trạng thái đã đọc theo từng tài khoản.
     */
    public function up(): void
    {
        if (!Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('event_key', 120)->nullable()->index();
                $table->string('target_role', 40)->index(); // admin | property_manager | sales | accountant | tenant | all
                $table->uuid('target_user_id')->nullable()->index();
                $table->uuid('building_id')->nullable()->index();
                $table->string('type', 20)->default('info'); // success | info | warning | error
                $table->string('category', 40)->default('system');
                $table->string('badge_text', 80)->default('THÔNG BÁO');
                $table->string('title', 255);
                $table->text('subtitle')->nullable();
                $table->string('action_url', 255)->nullable();
                $table->string('target_tab', 80)->nullable();
                $table->string('nav_id', 80)->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('system_notification_reads')) {
            Schema::create('system_notification_reads', function (Blueprint $table) {
                $table->id();
                $table->string('reader_type', 120);
                $table->uuid('reader_id');
                $table->string('notification_key', 150);
                $table->timestamp('read_at')->useCurrent();

                $table->unique(['reader_type', 'reader_id', 'notification_key'], 'uq_sys_notif_read_user_key');
                $table->index(['reader_type', 'reader_id'], 'idx_sys_notif_read_user');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_notification_reads');
        Schema::dropIfExists('system_notifications');
    }
};
