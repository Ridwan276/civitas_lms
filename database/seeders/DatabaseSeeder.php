<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'username' => 'testuser',
            'nim' => 'NIM000',
        ]);
        
        DB::table('users')->insert([
            'name' => 'Admin Demo',
            'email' => 'admin@demo.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);
        
        User::create([
            'name' => 'Dosen Demo',
            'email' => 'dosen@demo.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'role' => 'dosen',
            'username' => 'dosen',
            'nim' => 'NIM002',
        ]);
        
        User::create([
            'name' => 'Ridwan',
            'email' => 'mahasiswa@demo.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'role' => 'mahasiswa',
            'username' => 'ridwan',
            'nim' => 'NIM003',
        ]);
    }
}
