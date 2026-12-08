<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// BAB 11 (Relasi one-to-many + upload file): buyer memesan mobil dan mengunggah KTP
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->string('phone', 20);
            $table->text('note')->nullable();
            $table->string('document');                        // file KTP (pdf/jpg/png)
            $table->string('status', 20)->default('Pending'); // Pending / Accepted / Rejected
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
