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
            $table->foreignId('tour_id')->constrained('tours')->onDelete('cascade'); // 👈 INI YANG HILANG
            $table->string('status'); // "Mulai", "1", "2", "3", "Selesai"
            $table->string('place'); // Nama tempat
            $table->text('description')->nullable(); // Deskripsi perjalanan
            $table->string('duration')->nullable(); // Durasi di tempat ini
            $table->integer('order_index')->default(0); // Urutan rute
            $table->timestamps();
        });

        Schema::table('tour_routes', function (Blueprint $table) {
            $table->integer('order')->default(0)->after('status');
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
