<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProduksTable extends Migration
{
    public function up()
{
    Schema::create('produk', function (Blueprint $table) {
        $table->id();
        $table->string('nama_produk', 100);
        $table->string('kategori', 100);
        $table->integer('harga');
        $table->integer('stok');
        $table->timestamps();
    });
}


    public function down()
    {
        Schema::dropIfExists('produk');
    }
}
