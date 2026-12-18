<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('email')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->dropColumn(['pendidikan_terakhir', 'email']);
        });
    }
};
