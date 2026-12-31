<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tributacao_empresa', function (Blueprint $table) {
            $table->increments('id_tributacao_empresa');
            $table->unsignedInteger('id_empresa');
            $table->unsignedInteger('id_regime');
            $table->unsignedInteger('id_enquadramento')->nullable();
            $table->date('data_inicio');
            $table->date('data_fim')->nullable();
            $table->timestamps();

            $table->index(['id_empresa', 'data_inicio', 'data_fim'], 'idx_tributacao_empresa_vigencia');

            $table->foreign('id_empresa', 'fk_tributacao_empresa_empresa')
                ->references('id_empresa')
                ->on('empresa')
                ->cascadeOnDelete();

            $table->foreign('id_regime', 'fk_tributacao_empresa_regime')
                ->references('id_regime')
                ->on('regime_tributario')
                ->restrictOnDelete();

            $table->foreign('id_enquadramento', 'fk_tributacao_empresa_enquadramento')
                ->references('id_enquadramento')
                ->on('enquadramento')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tributacao_empresa');
    }
};
