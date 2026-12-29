<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'facebook_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('facebook_id')->nullable()->unique();
            });
        }

        if (! Schema::hasColumn('users', 'mobile')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('mobile')->nullable()->unique();
            });
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('mobile')->nullable()->change();
            });
        }

        if (Schema::hasColumn('password_reset_tokens', 'mobile')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                $table->dropUnique(['mobile']);
                $table->dropColumn('mobile');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['facebook_id']);
            $table->dropColumn('facebook_id');
        });
    }
};
