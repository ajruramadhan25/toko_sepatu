<?php

namespace Database\Seeders;

use App\Models\Shoe;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Sepatu',
            'email' => 'admin@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('admin123'),
        ]);

        User::factory()->create([
            'name' => 'Karyawan Toko',
            'email' => 'karyawan@gmail.com',
            'role' => 'karyawan',
            'password' => bcrypt('karyawan123'),
        ]);

        User::factory()->create([
            'name' => 'Pelanggan Demo',
            'email' => 'customer@gmail.com',
            'role' => 'customer',
            'password' => bcrypt('customer123'),
        ]);

        Shoe::insert([
            [
                'name' => 'Urban Runner',
                'slug' => 'urban-runner',
                'brand' => 'NovaWalk',
                'type' => 'Sneakers',
                'description' => 'Sepatu casual modern dengan bantalan ringan untuk pemakaian sehari-hari.',
                'price' => 599000,
                'stock' => 18,
                'image' => 'https://images.unsplash.com/photo-1519669556877-7d72d43c29f7?auto=format&fit=crop&w=900&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Street Glide',
                'slug' => 'street-glide',
                'brand' => 'Stride',
                'type' => 'Lifestyle',
                'description' => 'Desain sleek dengan detail tonal yang cocok untuk gaya urban kontemporer.',
                'price' => 749000,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1512953934504-7cf7530a37db?auto=format&fit=crop&w=900&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Active Sprint',
                'slug' => 'active-sprint',
                'brand' => 'MotionLab',
                'type' => 'Running',
                'description' => 'Ringan, cepat, dan penuh gaya untuk lari pagi dan aktivitas olahraga ringan.',
                'price' => 849000,
                'stock' => 14,
                'image' => 'https://images.unsplash.com/photo-1508606572321-901ea4437073?auto=format&fit=crop&w=900&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
