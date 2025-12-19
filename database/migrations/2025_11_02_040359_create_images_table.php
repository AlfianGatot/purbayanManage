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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('path'); // Path gambar
            $table->string('alt')->nullable(); // Alt text untuk SEO
            $table->boolean('is_primary')->default(false); // Gambar utama
            $table->integer('order')->default(0); // Urutan gambar
            
            // Polymorphic columns 👇
            $table->morphs('imageable'); // Membuat imageable_id dan imageable_type
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
