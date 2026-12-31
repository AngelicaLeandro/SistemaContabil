<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa', function (Blueprint $table) {
            $table->increments('id_empresa');
            $table->string('cnpj', 18)->unique('uq_empresa_cnpj');
            $table->string('razao_social', 180)->index('idx_empresa_razao_social');
            $table->string('ie', 30)->nullable();
            $table->unsignedInteger('id_uf');
            $table->timestamp('ultimo_acesso')->nullable()->index('idx_empresa_ultimo_acesso');
            $table->timestamps();

            $table->foreign('id_uf', 'fk_empresa_uf')
                ->references('id_uf')
                ->on('uf')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa');
    }
};
