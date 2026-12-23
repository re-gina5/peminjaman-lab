<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['mahasiswa', 'petugas'])
                ->default('mahasiswa');
        });

        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120)->unique();
            $table->unsignedInteger('stok_total');
            $table->unsignedInteger('stok_tersedia');
            $table->timestamps();
        });

        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users');
            $table->foreignId('alat_id')->constrained('alats');
            $table->foreignId('petugas_id')->nullable()->constrained('users');
            $table->unsignedInteger('jumlah');
            $table->date('rencana_kembali');
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status', [
                'Menunggu',
                'Disetujui',
                'Ditolak',
                'Dipinjam',
                'Dikembalikan',
            ])->default('Menunggu');
            $table->string('alasan_penolakan', 500)->nullable();
            $table->timestamps();
            $table->index(['alat_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
        Schema::dropIfExists('alats');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};