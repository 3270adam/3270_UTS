<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        \App\Models\User::create([
            'name' => 'Admin Amikom',
            'email' => 'admin@amikom.ac.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Categories
        $category = \App\Models\Category::create([
            'name' => 'Seminar IT',
            'slug' => 'seminar-it',
        ]);

        $category2 = \App\Models\Category::firstOrCreate([
            'name' => 'Entertainment',
            'slug' => 'entertainment',
        ]);

        $category3 = \App\Models\Category::firstOrCreate([
            'name' => 'Education',
            'slug' => 'education',
        ]);

        $category4 = \App\Models\Category::firstOrCreate([
            'name' => 'Programming',
            'slug' => 'programming',
        ]);

        $category5 = \App\Models\Category::firstOrCreate([
            'name' => 'E-sport',
            'slug' => 'e-sport',
        ]);

        // 3. Events
        \App\Models\Event::create([
            'category_id' => $category2->id,
            'title' => 'Jazz Night 2025',
            'description' => 'Nikmati malam yang indah dengan alunan musik jazz yang merdu.',
            'date' => '2026-05-10 19:00:00',
            'location' => 'Amikom Baru',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/concert.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'Hackaton - Unleash Your Inner Developer',
            'description' => 'Ayo asah skill coding kamu dan ciptakan solusi inovatif!',
            'date' => '2026-05-05 10:00:00',
            'location' => 'Inkubator Amikom',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/hackathon.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category->id,
            'title' => 'AI & FUTURE TECH SUMMIT 2026',
            'description' => 'Jelajahi tren AI dan teknologi masa depan.',
            'date' => '2026-05-01 13:00:00',
            'location' => 'Cinema Unit 6',
            'price' => 50000,
            'stock' => 100,
            'poster_path' => 'posters/workshop.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'Workshop Data Science Dasar',
            'description' => 'Pelajari dasar-dasar data science mulai dari Python hingga visualisasi data.',
            'date' => '2026-05-12 09:00:00',
            'location' => 'Lab Komputer 1',
            'price' => 75000,
            'stock' => 50,
            'poster_path' => 'posters/hackathon.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category4->id,
            'title' => 'Laravel Bootcamp 2026',
            'description' => 'Pelatihan intensif membangun web app menggunakan Laravel dari nol.',
            'date' => '2026-05-15 08:00:00',
            'location' => 'Ruang Seminar A',
            'price' => 100000,
            'stock' => 80,
            'poster_path' => 'posters/workshop.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category5->id,
            'title' => 'Mobile Legends Tournament',
            'description' => 'Turnamen e-sport terbesar dengan hadiah jutaan rupiah.',
            'date' => '2026-05-20 13:00:00',
            'location' => 'Auditorium Amikom',
            'price' => 25000,
            'stock' => 200,
            'poster_path' => 'posters/MobileLegends.jpg',
        ]);

        \App\Models\Event::create([
            'category_id' => $category2->id,
            'title' => 'Stand Up Comedy Night',
            'description' => 'Hiburan malam dengan komika lokal dan nasional.',
            'date' => '2026-05-18 19:30:00',
            'location' => 'Amikom Baru',
            'price' => 40000,
            'stock' => 120,
            'poster_path' => 'posters/concert.png',
        ]);

        \App\Models\Event::create([
            'category_id' => $category3->id,
            'title' => 'Seminar Beasiswa Luar Negeri',
            'description' => 'Panduan lengkap mendapatkan beasiswa ke luar negeri.',
            'date' => '2026-05-22 10:00:00',
            'location' => 'Ruang Aula Utama',
            'price' => 30000,
            'stock' => 150,
            'poster_path' => 'posters/hackathon.png',
        ]);
    }
}
