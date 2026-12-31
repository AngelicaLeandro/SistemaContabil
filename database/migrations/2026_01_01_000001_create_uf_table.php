<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uf', function (Blueprint $table) {
            $table->increments('id_uf');
            $table->char('sigla', 2)->unique('uq_uf_sigla');
            $table->string('nome', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uf');
    }
};
