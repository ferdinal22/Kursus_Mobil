<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // HAPUS BARIS 'profile_photo_path' KARENA SUDAH ADA!
            // $table->string('profile_photo_path', 2048)->nullable()->after('password'); 
            
            // HANYA TAMBAHKAN KOLOM 'profile_photo_url'
            // Gunakan after('password') atau after kolom lain yang sudah ada
            $table->string('profile_photo_url', 2048)->nullable()->after('password'); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // HANYA HAPUS KOLOM YANG DITAMBAHKAN DI SINI
            $table->dropColumn('profile_photo_url');
            // $table->dropColumn('profile_photo_path'); // Jangan dihapus!
        });
    }
};