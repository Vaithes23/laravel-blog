<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
           \App\Models\User::create([
            'name'              => 'Vaitheswari',
            'email'             => 'admin345@blog.com',
            'password'          => bcrypt('bloguser@26'),
            'email_verified_at' => now(),
        ]);
    }
}
