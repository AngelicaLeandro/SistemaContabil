<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquadramento', function (Blueprint $table) {
            $table->increments('id_enquadramento');
            $table->string('descricao', 50)->unique('uq_enquadramento_descricao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquadramento');
    }
};
