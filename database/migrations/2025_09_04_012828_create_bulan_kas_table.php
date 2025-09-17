<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bulan_kas', function (Blueprint $table) {
            $table->id();
            $table->string('bulan');
            $table->integer('jumlah_target');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bulan_kas');
    }
};
