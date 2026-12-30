<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'operator'] as $tag) {
            Role::firstOrCreate(['tag' => $tag]); // firstOrCreate busca por el campo 'tag' y si no lo encuentra, crea un nuevo registro con ese valor. Similar a updateOrCreate pero más simple, ya que no necesitamos actualizar otros campos.
        }
    }
}
