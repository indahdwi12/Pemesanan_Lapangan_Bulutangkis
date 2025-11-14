<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan');
            $table->unsignedBigInteger('lapangan_id');
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->timestamps();

            $table->foreign('lapangan_id')
                  ->references('id')
                  ->on('lapangan')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('booking');
    }
};
