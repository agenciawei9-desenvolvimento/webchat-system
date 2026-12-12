<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->string('chat_mode')->default('bot')->after('status'); // bot|human
            $table->boolean('awaiting_agent')->default(false)->after('chat_mode');
        });
        Schema::table('flow_steps', function (Blueprint $table) {
            $table->boolean('is_handover')->default(false)->after('is_start');
        });
    }
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['chat_mode','awaiting_agent']);
        });
        Schema::table('flow_steps', function (Blueprint $table) {
            $table->dropColumn('is_handover');
        });
    }
};
