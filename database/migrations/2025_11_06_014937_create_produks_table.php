<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
    Schema::create('produks', function (Blueprint $table) {
        $table->id('id_produjk'); // Sesuai LRS di gbr b.jpeg
        $table->string('nama_produk');
        $table->decimal('price', 10, 2);
        $table->string('jenis');
        $table->integer('stock');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('produks');
    }
};
