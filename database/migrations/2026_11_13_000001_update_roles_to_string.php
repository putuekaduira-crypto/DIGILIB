<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ubah tipe data menjadi string (jika sebelumnya enum/kaku)
            if (Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->change();
            } else {
                $table->string('role')->default('user');
            }
        });

        // Jadikan Putu Eka (ID 1 atau email Eka@gmail.com) sebagai Super Admin
        DB::table('users')->where('id', 1)->orWhere('email', 'Eka@gmail.com')->update(['role' => 'super_admin']);
    }

    public function down(): void
    {
        // Biarkan kosong
    }
};
