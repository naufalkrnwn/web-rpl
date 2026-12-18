<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasNip = Schema::hasColumn('gurus', 'nip');
        $hasNamaGuru = Schema::hasColumn('gurus', 'nama_guru');
        $hasMataPelajaran = Schema::hasColumn('gurus', 'mata_pelajaran');

        Schema::table('gurus', function (Blueprint $table) use ($hasNip, $hasNamaGuru, $hasMataPelajaran) {
            if (!$hasNip) {
                $table->string('nip')->nullable()->unique();
            }

            if (!$hasNamaGuru) {
                $table->string('nama_guru')->nullable();
            }

            if (!$hasMataPelajaran) {
                $table->string('mata_pelajaran')->nullable();
            }
        });
    }

    public function down(): void
    {
        // These columns are part of the canonical gurus table schema.
    }
};
