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
    Schema::create('fakturs', function (Blueprint $table) {
        $table->string('no_faktur')->primary(); // Sesuai LRS
        $table->date('tgl_faktur');
        $table->date('due_date');
        $table->string('metode_bayar');
        $table->decimal('ppn', 10, 2)->default(0);
        $table->decimal('dp', 10, 2)->default(0);
        $table->decimal('grand_total', 10, 2);
        $table->string('user'); // Bisa diganti jadi foreignId ke users table

        // Foreign Keys
        $table->foreignId('id_customer')->constrained('customers', 'id_customer');
        $table->foreignId('id_perusahaan')->constrained('perusahaans', 'id_perusahaan');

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
        Schema::dropIfExists('fakturs');
    }
};
