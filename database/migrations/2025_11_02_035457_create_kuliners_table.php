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
        Schema::create('kuliners', function (Blueprint $table) {
            $table->id();
            $table->string('nama_restoran');
            $table->text('alamat');
            $table->string('link_maps')->nullable();
            $table->string('telepon')->nullable();
            $table->string('range_harga')->nullable();
            $table->text('fasilitas')->nullable();
            $table->text('deskripsi_restoran');
            $table->string('gambar_restoran')->nullable();
            $table->timestamps();
        });

        Schema::table('kuliners', function (Blueprint $table) {
            $table->string('slug')->unique()->after('nama_restoran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuliners');
    }
};
