<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('jabatan');
        });

        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn('foto');
        });

        Schema::table('program_kerjas', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
