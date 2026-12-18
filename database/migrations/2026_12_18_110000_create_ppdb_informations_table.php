<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppdb_informations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('academic_year', 20);
            $table->text('description');
            $table->date('registration_opens_at')->nullable();
            $table->date('registration_closes_at')->nullable();
            $table->text('requirements')->nullable();
            $table->text('admission_paths')->nullable();
            $table->text('procedure')->nullable();
            $table->string('registration_url', 2048)->nullable();
            $table->string('announcement_url', 2048)->nullable();
            $table->string('contact')->nullable();
            $table->string('poster_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_informations');
    }
};
