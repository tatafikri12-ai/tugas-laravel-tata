<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id('id_obat');
            $table->string('kode_obat')->unique();
            $table->string('nama_obat');
            $table->decimal('harga', 10, 2);
            $table->integer('stok');
            $table->foreignId('id_kategori')
                ->constrained('kategoris', 'id_kategori')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};