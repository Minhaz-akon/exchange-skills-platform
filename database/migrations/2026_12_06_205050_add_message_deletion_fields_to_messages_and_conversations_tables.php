<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('deleted_for_user_one_at')->nullable();
            $table->timestamp('deleted_for_user_two_at')->nullable();
            $table->timestamp('unsent_at')->nullable();
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->timestamp('cleared_for_user_one_at')->nullable();
            $table->timestamp('cleared_for_user_two_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn([
                'deleted_for_user_one_at',
                'deleted_for_user_two_at',
                'unsent_at',
            ]);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn([
                'cleared_for_user_one_at',
                'cleared_for_user_two_at',
            ]);
        });
    }
};
