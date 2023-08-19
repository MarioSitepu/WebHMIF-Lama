<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCareer1Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('career_1', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('nama_perusahaan');
            $table->string('logo_perusahaan')->nullable();
            $table->string('lokasi_kerja');
            $table->string('jenis_pekerjaan');
            $table->date('mulai_pendaftaran');
            $table->date('deadline_pendaftaran');
            $table->string('jenis_pelaksanaan');
            $table->longText('deskripsi')->nullable();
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
        Schema::dropIfExists('career_1');
    }
}
