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
        Schema::create('mentor', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->unsignedBigInteger('mitra_id')->nullable()->default(null);
            $table->string('nama', 100);
            $table->string('no_hp', 15);
            $table->string('email', 100);
            $table->string('jabatan', 100);
            $table->string('bidang_keahlian', 100);
            $table->string('alamat', 255)->nullable();
            $table->foreign('mitra_id')->references('id')->on('mitra')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentor');
    }
};
