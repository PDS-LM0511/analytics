<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@tienda.test'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
            ],
        );
        $admin->forceFill(['is_admin' => true])->save();
    }
}
