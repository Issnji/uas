<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// BAB 7 & 9 (Middleware & Role): proyek ini memakai 2 peran, 'admin' dan 'buyer'.
// Guest = pengunjung yang belum login, jadi tidak perlu disimpan di database.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('buyer')->change();
            $table->string('phone', 20)->nullable()->after('role');
        });

        DB::table('users')->where('role', 'user')->update(['role' => 'buyer']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'buyer')->update(['role' => 'user']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->change();
            $table->dropColumn('phone');
        });
    }
};
