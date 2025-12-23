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
        Schema::create('artikels', function (Blueprint $table) {
        $table->id();
        $table->string('judul', 200);
        $table->text('isi');
        $table->string('gambar', 200)->nullable();
        $table->boolean('status')->default(0);
        $table->string('slug', 200)->nullable();
        $table->unsignedBigInteger('id_kategori')->nullable();
        $table->foreign('id_kategori')->references('id')->on('kategoris')->onDelete('set null');
        $table->timestamps();
    });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikels');
    }
};
