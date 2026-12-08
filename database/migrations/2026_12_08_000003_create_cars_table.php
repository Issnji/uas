<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// BAB 3 (Migration), BAB 10 (kolom foto upload), BAB 12 (kolom slug untuk URL SEO)
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();                 // contoh: toyota-avanza-g-2021
            $table->unsignedSmallInteger('year');
            $table->unsignedBigInteger('price');              // disimpan angka, ditampilkan Rp
            $table->unsignedInteger('mileage')->default(0);   // kilometer
            $table->string('transmission', 20);               // Manual / Otomatis
            $table->string('fuel', 20);                       // Bensin / Diesel / Hybrid / Listrik
            $table->string('color', 30)->nullable();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();              // foto utama
            $table->string('status', 20)->default('tersedia'); // tersedia / dipesan / terjual
            $table->date('listed_at')->nullable();            // tanggal mulai dijual
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
