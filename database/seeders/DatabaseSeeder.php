<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('categorias')->insert([
            ['nome' => 'Eletrônicos', 'descricao' => 'Produtos eletrônicos'],
            ['nome' => 'Roupas', 'descricao' => 'Roupas e acessórios'],
            ['nome' => 'Alimentos', 'descricao' => 'Alimentos e bebidas'],
        ]);
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
