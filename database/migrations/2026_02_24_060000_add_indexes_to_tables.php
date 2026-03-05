<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->index('slug');
            $table->index('status');
            $table->index('published_at');
        });

        Schema::table('anggotas', function (Blueprint $table) {
            $table->index('status_aktif');
            $table->index('angkatan');
        });

        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('galeris', function (Blueprint $table) {
            $table->index('kategori');
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropIndex(['slug']);
            $table->dropIndex(['status']);
            $table->dropIndex(['published_at']);
        });

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropIndex(['status_aktif']);
            $table->dropIndex(['angkatan']);
        });

        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('galeris', function (Blueprint $table) {
            $table->dropIndex(['kategori']);
            $table->dropIndex(['tanggal']);
        });
    }
};
