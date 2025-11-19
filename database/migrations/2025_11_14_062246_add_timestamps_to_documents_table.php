<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tambah timestamps hanya kalau belum ada
        if (! Schema::hasColumn('documents', 'created_at')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Hapus kolom hanya jika memang ada
        if (Schema::hasColumn('documents', 'created_at')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn(['created_at', 'updated_at']);
            });
        }
    }
};

