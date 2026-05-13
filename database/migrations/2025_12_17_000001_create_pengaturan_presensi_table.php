<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pengaturan_presensi', function (Blueprint $table) {
            $table->id();
            $table->decimal('lat_kantor', 10, 7)->nullable();
            $table->decimal('long_kantor', 10, 7)->nullable();
            $table->integer('radius_meter')->default(100);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengaturan_presensi');
    }
};
