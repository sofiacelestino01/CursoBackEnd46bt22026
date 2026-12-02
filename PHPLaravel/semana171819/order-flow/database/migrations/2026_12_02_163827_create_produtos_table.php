<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->restrictOnDelete();

            $table->string('nome', 120);
            $table->text('descricao')->nullable();
            $table->string('tipo', 20);
            $table->decimal('preco', 10, 2);
            $table->string('status', 20)->default('ATIVO');
            $table->integer('duracao_minutos')->nullable();
            $table->integer('quantidade_estoque')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};