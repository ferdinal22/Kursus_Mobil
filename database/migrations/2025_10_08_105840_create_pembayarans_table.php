<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal')->onDelete('set null');
            $table->string('metode_pembayaran')->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->date('tanggal_bayar')->default(now());
            $table->enum('status', ['Menunggu', 'Lunas', 'Dibatalkan'])->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
