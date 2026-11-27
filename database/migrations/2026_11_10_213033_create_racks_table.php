<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('racks', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Rak A-01
            $table->string('location')->nullable(); // Contoh: Lantai 1, Sayap Kanan
            $table->integer('capacity')->default(100); // Kapasitas buku
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};
