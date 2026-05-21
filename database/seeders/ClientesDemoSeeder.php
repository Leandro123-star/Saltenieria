<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class ClientesDemoSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = [
            ['nombres' => 'Juan Carlos',  'apellidos' => 'Rodríguez Pérez',  'celular' => '71112233', 'nit' => '1234567',   'razon_social' => 'Rodríguez Servicios SRL', 'direccion' => 'Av. América 1500'],
            ['nombres' => 'Daniela',      'apellidos' => 'Soliz Vargas',     'celular' => '71223344', 'nit' => '7654321',   'razon_social' => null,                     'direccion' => 'Calle Sucre 234'],
            ['nombres' => 'Roberto',      'apellidos' => 'Mamani Quispe',    'celular' => '71334455', 'nit' => null,        'razon_social' => null,                     'direccion' => 'Plaza Principal s/n'],
            ['nombres' => 'Elena',        'apellidos' => 'Fernández Torrez', 'celular' => '71445566', 'nit' => '5566778',   'razon_social' => 'Boutique Elena',          'direccion' => 'Av. Heroínas 850'],
            ['nombres' => 'Miguel Ángel', 'apellidos' => 'Choque Apaza',     'celular' => '71556677', 'nit' => '8899001',   'razon_social' => null,                     'direccion' => 'Calle Junín 67'],
            ['nombres' => 'Carmen',       'apellidos' => 'Villarroel Cruz',  'celular' => '71667788', 'nit' => null,        'razon_social' => null,                     'direccion' => 'Av. Ayacucho 1234'],
            ['nombres' => 'Luis',         'apellidos' => 'Aguilar Rojas',    'celular' => '71778899', 'nit' => '3344556',   'razon_social' => 'Aguilar & Cía',           'direccion' => 'Calle Bolívar 56'],
            ['nombres' => 'Patricia',     'apellidos' => 'Méndez Salinas',   'celular' => '71889900', 'nit' => null,        'razon_social' => null,                     'direccion' => 'Av. Pando 234'],
            ['nombres' => 'Andrés',       'apellidos' => 'Coria Mendoza',    'celular' => '71990011', 'nit' => '9988776',   'razon_social' => 'Comercial Coria',         'direccion' => 'Calle 25 de Mayo 100'],
            ['nombres' => 'Sofía',        'apellidos' => 'Limachi Yapu',     'celular' => '72001122', 'nit' => null,        'razon_social' => null,                     'direccion' => 'Av. Villazón 567'],
            ['nombres' => 'Diego',        'apellidos' => 'Cardozo Salazar',  'celular' => '72112233', 'nit' => '4455667',   'razon_social' => null,                     'direccion' => 'Calle España 234'],
            ['nombres' => 'Valeria',      'apellidos' => 'Justiniano Lopez', 'celular' => '72223344', 'nit' => '7766554',   'razon_social' => 'Eventos Valeria',         'direccion' => 'Av. Cobija 100'],
        ];

        foreach ($clientes as $c) {
            Cliente::firstOrCreate(
                ['nombres' => $c['nombres'], 'apellidos' => $c['apellidos']],
                array_merge($c, ['activo' => 1, 'creado_el' => now()])
            );
        }
    }
}
