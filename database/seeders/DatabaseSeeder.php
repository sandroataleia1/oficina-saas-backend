<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@oficina.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Mechanic user
        User::create([
            'name'     => 'Mecânico Teste',
            'email'    => 'mecanico@oficina.com',
            'password' => Hash::make('password'),
            'role'     => 'mechanic',
        ]);

        // Sample customers + vehicles
        $customer = Customer::create([
            'name'     => 'João Silva',
            'phone'    => '(11) 99999-1234',
            'document' => '123.456.789-00',
        ]);

        $customer->vehicles()->create([
            'plate'   => 'ABC-1234',
            'brand'   => 'Volkswagen',
            'model'   => 'Gol',
            'year'    => 2019,
            'mileage' => 45000,
        ]);

        // Sample services
        Service::insert([
            ['name' => 'Troca de Óleo',              'price' => 80.00,  'description' => 'Incluí filtro', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Alinhamento e Balanceamento', 'price' => 120.00, 'description' => null,            'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Revisão de Freios',           'price' => 200.00, 'description' => null,            'created_at' => now(), 'updated_at' => now()],
        ]);

        // Sample products
        Product::insert([
            ['name' => 'Filtro de Óleo',   'price' => 25.00,  'stock_quantity' => 20, 'sku' => 'FO-001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pastilha de Freio','price' => 85.00,  'stock_quantity' => 10, 'sku' => 'PF-001', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Correia Dentada',  'price' => 150.00, 'stock_quantity' => 5,  'sku' => 'CD-001', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
