<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const ON_DELETE_SET_NULL = 'set null';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedBigInteger('mentor_id')->nullable()->default(null);
            $table->unsignedBigInteger('dosen_id')->nullable();
            $table->unsignedBigInteger('mitra_id')->nullable()->default(null);
            $table->string('nama', 100);
            $table->string('no_hp', 15);
            $table->string('jurusan', 100);
            $table->string('fakultas', 100);
            $table->foreign('mentor_id')->references('id')->on('mentor')->onDelete(self::ON_DELETE_SET_NULL);
            $table->foreign('dosen_id')->references('id')->on('dosen')->onDelete(self::ON_DELETE_SET_NULL);
            $table->foreign('mitra_id')->references('id')->on('mitra')->onDelete(self::ON_DELETE_SET_NULL);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
