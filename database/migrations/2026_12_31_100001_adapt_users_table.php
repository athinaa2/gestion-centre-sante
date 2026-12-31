<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('last_name', 100)->after('id');
            $table->string('first_name', 100)->after('last_name');
            $table->enum('role', ['patient', 'nurse', 'doctor', 'admin'])->default('patient')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->dateTime('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_name', 'first_name', 'role', 'is_active', 'last_login_at']);
            $table->string('name')->default('')->after('id');
        });
    }
};
