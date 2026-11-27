<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = ['code', 'slug', 'kelompok', 'ddc_code', 'ddc_label', 'description', 'icon', 'status'];

    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'code'))        $table->string('code', 30)->nullable();
            if (! Schema::hasColumn('categories', 'slug'))        $table->string('slug', 120)->nullable();
            if (! Schema::hasColumn('categories', 'kelompok'))    $table->string('kelompok', 60)->nullable();
            if (! Schema::hasColumn('categories', 'ddc_code'))    $table->string('ddc_code', 20)->nullable();
            if (! Schema::hasColumn('categories', 'ddc_label'))   $table->string('ddc_label', 80)->nullable();
            if (! Schema::hasColumn('categories', 'description')) $table->text('description')->nullable();
            if (! Schema::hasColumn('categories', 'icon'))        $table->string('icon', 60)->nullable();
            if (! Schema::hasColumn('categories', 'status'))      $table->string('status', 20)->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            foreach ($this->columns as $col) {
                if (Schema::hasColumn('categories', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
