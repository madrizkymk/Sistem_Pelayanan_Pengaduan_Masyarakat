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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelapor_id')->constrained()->cascadeOnDelete();
            $table->string('no_pengaduan')->unique();
            $table->enum('kategori', [
                'Sosial dan Lingkungan Hidup',
                'Pendidikan dan Kreativitas',
                'Siaga Bencana',
                'Seni dan Olahraga',
                'Lainnya',
            ])->index();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('foto')->nullable();
            $table->enum('status', [
                'dikirim',
                'diverifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('dikirim')->index();
            $table->foreignId('bidang_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['pelapor_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
