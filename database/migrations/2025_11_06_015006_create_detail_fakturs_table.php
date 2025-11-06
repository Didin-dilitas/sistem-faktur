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
    Schema::create('detail_fakturs', function (Blueprint $table) {
        // Foreign Keys
        $table->string('no_faktur');
        $table->unsignedBigInteger('id_produjk'); // Sesuai LRS

        $table->integer('qty');
        $table->decimal('price', 10, 2); // Harga saat transaksi

        $table->foreign('no_faktur')->references('no_faktur')->on('fakturs')->onDelete('cascade');
        $table->foreign('id_produjk')->references('id_produjk')->on('produks')->onDelete('cascade');

        // Composite Primary Key
        $table->primary(['no_faktur', 'id_produjk']);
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
        Schema::dropIfExists('detail_fakturs');
    }
};
