<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'isbn')) $table->string('isbn')->nullable();
            if (!Schema::hasColumn('books', 'publisher')) $table->string('publisher')->nullable();
            if (!Schema::hasColumn('books', 'year')) $table->integer('year')->nullable();
            if (!Schema::hasColumn('books', 'format')) $table->string('format')->default('PDF');
            if (!Schema::hasColumn('books', 'file_size')) $table->string('file_size')->nullable();
            if (!Schema::hasColumn('books', 'cover_image')) $table->string('cover_image')->nullable();
            if (!Schema::hasColumn('books', 'file_path')) $table->string('file_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['isbn', 'publisher', 'year', 'format', 'file_size', 'cover_image', 'file_path']);
        });
    }
};
