<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@pizzeria.com',
            'password' => Hash::make('pizzas'),
            'rol' => 'admin',
        ]);

        User::create([
            'name' => 'Recepcionista',
            'email' => 'recepcion@pizzeria.com',
            'password' => Hash::make('pizzas'),
            'rol' => 'recepcionista',
        ]);

        User::create([
            'name' => 'Simis Pizzas',
            'email' => 'simispizzas@lamejorpizza.com',
            'password' => Hash::make('pizzas'),
            'rol' => 'admin',   
        ]);
    }
}
