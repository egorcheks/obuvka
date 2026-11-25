<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('login')->unique()->after('id');
            $table->string('last_name')->nullable()->after('name');
            $table->string('middle_name')->nullable()->after('last_name');
            $table->string('phone')->nullable()->after('email');
            $table->enum('role', ['admin', 'manager', 'user'])->default('user')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login', 'last_name', 'middle_name', 'phone', 'role']);
        });
    }
};