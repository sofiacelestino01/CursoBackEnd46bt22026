<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produto;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cria as categorias
        $this->call(CategoriaSeeder::class);

        // Cria os fornecedores
        $this->call(FornecedorSeeder::class);

        // Cria 100 produtos
        Produto::factory()->count(100)->create();
    }
}