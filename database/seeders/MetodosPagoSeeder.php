<?php

namespace Database\Seeders;

use App\Models\MetodoPago;
use Illuminate\Database\Seeder;

class MetodosPagoSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Efectivo', 'QR', 'Transferencia'] as $nombre) {
            MetodoPago::firstOrCreate(['nombre' => $nombre], ['activo' => 1]);
        }
    }
}
