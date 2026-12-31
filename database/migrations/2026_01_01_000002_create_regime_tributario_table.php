<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regime_tributario', function (Blueprint $table) {
            $table->increments('id_regime');
            $table->string('descricao', 100)->unique('uq_regime_tributario_descricao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regime_tributario');
    }
};
