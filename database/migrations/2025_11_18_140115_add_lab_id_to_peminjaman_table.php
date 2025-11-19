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
        Schema::table('peminjaman', function (Blueprint $table) {
            // Tambahkan kolom lab_id
            $table->unsignedBigInteger('lab_id')->after('alat_id')->nullable();

            // Foreign key ke tabel laboratorium
            $table->foreign('lab_id')->references('id')->on('laboratorium')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Hapus foreign key & kolom jika rollback
            $table->dropForeign(['lab_id']);
            $table->dropColumn('lab_id');
        });
    }
};