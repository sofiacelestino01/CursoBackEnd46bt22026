
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aluno_id')
                ->constrained('alunos')
                ->restrictOnDelete();

            $table->string('profissional', 120);
            $table->string('sala', 80);

            $table->date('data_agendamento');
            $table->time('hora_inicio');
            $table->time('hora_fim');

            $table->decimal('valor_total', 10, 2)->default(0);
            $table->string('status', 20)->default('PENDENTE');
            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
