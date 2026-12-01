<?php

namespace Database\Seeders;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        $admin = User::factory()->create([
            'name'  => 'Administrador',
            'email' => 'admin@soporte.com',
            'password' => 'admin12345',
        ]);
        $admin->role = 'admin';
        $admin->save();

        // Usuario normal de prueba
        $user = User::factory()->create([
            'name'  => 'Usuario Demo',
            'email' => 'usuario@soporte.com',
            'password' => 'usuario12345',
        ]);
        SupportTicket::factory(5)->for($user)->create();

        // Otro usuario (para probar que no puede tocar tickets ajenos)
        $otro = User::factory()->create([
            'name'  => 'Docente Demo',
            'email' => 'docente@soporte.com',
            'password' => 'docente12345',
        ]);
        SupportTicket::factory(4)->for($otro)->create();
    }
}
