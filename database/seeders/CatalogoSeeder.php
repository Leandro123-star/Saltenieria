<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $salt = Categoria::firstOrCreate(['nombre' => 'Salteñas'], ['descripcion' => 'Salteñas tradicionales', 'activo' => 1, 'creado_el' => now()]);
        $beb = Categoria::firstOrCreate(['nombre' => 'Bebidas'], ['descripcion' => 'Bebidas frías y calientes', 'activo' => 1, 'creado_el' => now()]);
        $com = Categoria::firstOrCreate(['nombre' => 'Combos'], ['descripcion' => 'Combos y promociones', 'activo' => 1, 'creado_el' => now()]);

        $productos = [
            ['nombre' => 'Salteña de Carne', 'precio_venta' => 6.00, 'stock_diario' => 100, 'categoria_id' => $salt->id],
            ['nombre' => 'Salteña de Pollo', 'precio_venta' => 6.00, 'stock_diario' => 100, 'categoria_id' => $salt->id],
            ['nombre' => 'Salteña Mixta',   'precio_venta' => 7.00, 'stock_diario' => 50,  'categoria_id' => $salt->id],
            ['nombre' => 'Refresco 300ml',  'precio_venta' => 5.00, 'stock_diario' => 80,  'categoria_id' => $beb->id],
            ['nombre' => 'Agua 500ml',      'precio_venta' => 4.00, 'stock_diario' => 80,  'categoria_id' => $beb->id],
            ['nombre' => 'Combo Salteña + Refresco', 'precio_venta' => 10.00, 'stock_diario' => 50, 'categoria_id' => $com->id],
        ];

        foreach ($productos as $p) {
            Producto::firstOrCreate(
                ['nombre' => $p['nombre']],
                array_merge($p, ['disponible' => 1, 'activo' => 1, 'creado_el' => now()])
            );
        }
    }
}
