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
        Schema::create('tour_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained('tours')->onDelete('cascade');
            $table->string('place'); // Nama tempat
            $table->text('description')->nullable(); // Deskripsi perjalanan
            $table->string('duration')->nullable(); // Durasi (misal: 15 menit, 1 jam)
            $table->string('status'); // Mulai, 1, 2, 3, dst, Selesai
            $table->integer('order_index'); // Urutan rute
            $table->timestamps();
            
            // Index untuk optimasi query
            $table->index(['tour_id', 'order_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_routes');
    }
};