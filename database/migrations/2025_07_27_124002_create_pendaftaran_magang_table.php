<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftaran_magang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('nomor_hp', 20);
             $table->string('institusi'); // Nama SMK atau Universitas
            $table->string('jurusan'); // Jurusan pendaftar
            $table->string('surat_pengantar_kp'); // Path atau nama file untuk surat pengantar kerja praktik
            $table->string('kartu_identitas'); // Path atau nama file untuk KTM/Kartu Pelajar
            $table->string('cv')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->date('tanggal_keluar')->nullable();
            $table->enum('status_permohonan', ['Pending', 'Proses', 'Diterima', 'Ditolak'])->default('Pending');
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->text('keterangan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_magang');
    }
};
