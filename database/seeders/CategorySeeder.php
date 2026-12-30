<?php

namespace Database\Seeders;

use App\Models\Category;  // Este seeder se corresponde con el modelo Category
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Página web',
                'description' => 'Problemas con mi página, no carga o necesito ayuda técnica.',
                'is_active' => true,
            ],
            [
                'name' => 'Dominio',
                'description' => 'Comprar, renovar o conectar mi dominio al servidor.',
                'is_active' => true,
            ],
            [
                'name' => 'Pagos y facturas',
                'description' => 'Reportar un pago, pedir factura o cambiar mi plan.',
                'is_active' => true,
            ],
            [
                'name' => 'Otro',
                'description' => 'Cualquier otra consulta que no sea técnica ni de pagos.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(           // Permite que no se dupliquen categorías si se ejecuta el seeder varias veces (idempotencia: la ejecución repetida del seeder no genera duplicados)
                ['name' => $category['name']],  // name es el criterio de busqueda para saber si ya existe la categoría
                [
                    'description' => $category['description'],
                    'is_active' => $category['is_active'],
                ]
            );
        }
    }
}