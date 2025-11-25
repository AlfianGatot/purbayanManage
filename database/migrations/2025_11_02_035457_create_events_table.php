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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Nama Produk Event
            $table->string('slug')->unique();
            $table->text('description'); // Deskripsi Produk Event
            $table->string('address'); // Alamat
            $table->string('maps_link')->nullable(); // Link Google Maps
            $table->string('phone'); // Nomor Telepon
            $table->text('terms')->nullable(); // Ketentuan
            $table->text('facilities')->nullable(); // Fasilitas
            $table->date('start_date'); // Tanggal Mulai
            $table->date('end_date'); // Tanggal Selesai
            $table->time('start_time'); // Waktu Mulai
            $table->decimal('ticket_price', 10, 2)->default(0); // Harga Tiket
            $table->string('organizer')->nullable(); // Penyelenggara
            $table->string('venue')->nullable(); // Tempat Event
            $table->string('main_image')->nullable(); // Gambar Utama
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};