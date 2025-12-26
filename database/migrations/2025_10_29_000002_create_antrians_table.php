<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loket_id')->constrained('lokets')->onDelete('cascade');
            $table->string('nomor_antrian');
            $table->string('status')->default('menunggu'); // menunggu | dipanggil | selesai
            $table->timestamp('waktu_panggil')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('antrians');
    }
};
