<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (pemilik karya)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Informasi utama
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            // Media
            $table->string('thumbnail')->nullable();

            // Statistik
            $table->unsignedBigInteger('views')->default(0);

            // Optional: kategori portfolio (misal desain, foto, dll)
            $table->string('category')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
