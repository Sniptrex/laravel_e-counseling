<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama', 255);
            $table->string('mime', 100);
            $table->mediumText('isi'); // base64
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran');
    }
};
