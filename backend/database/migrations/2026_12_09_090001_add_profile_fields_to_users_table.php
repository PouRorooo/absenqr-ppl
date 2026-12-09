<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->nullable()->after('name');
            $table->enum('role', ['operator', 'guru'])->default('guru')->after('password');
            $table->string('no_whatsapp', 20)->nullable()->after('role');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('no_whatsapp');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->after('jenis_kelamin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'no_whatsapp', 'jenis_kelamin', 'status']);
        });
    }
};
