<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pix_pagamentos', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 77);
            $table->decimal('valor', 12, 2);
            $table->string('descricao', 140)->nullable();
            $table->string('status', 30)->default('pendente')->index();
            $table->string('end_to_end_id', 64)->nullable()->unique();
            $table->json('dados_destinatario')->nullable();
            $table->json('dados_retorno')->nullable();
            $table->text('erro_detail')->nullable();
            $table->timestamp('confirmado_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pix_pagamentos');
    }
};
