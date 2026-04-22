<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\News;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin NewsPortal',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create categories
        $categories = [
            ['name' => 'Teknologi'],
            ['name' => 'Bisnis'],
            ['name' => 'Olahraga'],
            ['name' => 'Kesehatan'],
            ['name' => 'Pendidikan'],
            ['name' => 'Politik'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $techCategory = Category::where('name', 'Teknologi')->first();
        $businessCategory = Category::where('name', 'Bisnis')->first();
        $sportCategory = Category::where('name', 'Olahraga')->first();

        // Create sample news
        $newsData = [
            [
                'title' => 'Revolusi AI: Bagaimana Kecerdasan Buatan Mengubah Dunia Kerja',
                'content' => '<p>Kecerdasan buatan (AI) telah menjadi salah satu teknologi paling transformatif di era modern. Dalam beberapa tahun terakhir, AI telah mengubah cara kita bekerja, berkomunikasi, dan menjalani kehidupan sehari-hari.</p><p>Menurut laporan terbaru dari World Economic Forum, AI diprediksi akan menciptakan 97 juta pekerjaan baru pada tahun 2025, sementara juga mengeliminasi 85 juta pekerjaan yang sudah ada. Ini menunjukkan pergeseran besar dalam lanskap ketenagakerjaan global.</p><p>Perusahaan-perusahaan teknologi besar seperti Google, Microsoft, dan OpenAI terus mengembangkan model AI yang semakin canggih. ChatGPT, misalnya, telah mencapai 100 juta pengguna dalam waktu dua bulan setelah peluncurannya, menjadikannya aplikasi dengan pertumbuhan tercepat dalam sejarah.</p><p>Namun, dengan kemajuan ini muncul juga tantangan etis dan regulasi. Pemerintah di seluruh dunia sedang berlomba untuk membuat kerangka hukum yang dapat mengatur penggunaan AI tanpa menghambat inovasi.</p>',
                'excerpt' => 'AI diprediksi akan menciptakan 97 juta pekerjaan baru pada tahun 2025, mengubah lanskap ketenagakerjaan global secara fundamental.',
                'category_id' => $techCategory->id,
                'is_published' => true,
            ],
            [
                'title' => 'Startup Indonesia Raih Pendanaan Seri B Senilai 50 Juta Dolar',
                'content' => '<p>Ekosistem startup Indonesia kembali menunjukkan geliat positifnya. Sebuah startup teknologi finansial (fintech) asal Jakarta berhasil mengamankan pendanaan Seri B senilai 50 juta dolar AS atau sekitar Rp 750 miliar.</p><p>Putaran pendanaan ini dipimpin oleh Sequoia Capital India dengan partisipasi dari investor existing seperti East Ventures dan Alpha JWC Ventures. Dana segar ini akan digunakan untuk ekspansi ke kota-kota tier 2 dan 3 di Indonesia, serta pengembangan produk baru.</p><p>CEO startup tersebut menyatakan, "Kami sangat bersyukur atas kepercayaan yang diberikan investor. Ini membuktikan bahwa inovasi dari Indonesia mampu bersaing di tingkat global."</p><p>Dengan pendanaan ini, valuasi perusahaan diperkirakan mencapai 300 juta dolar AS, menjadikannya salah satu centaur terbaru di Asia Tenggara.</p>',
                'excerpt' => 'Startup fintech Indonesia berhasil mengamankan pendanaan Seri B senilai 50 juta dolar AS untuk ekspansi bisnis.',
                'category_id' => $businessCategory->id,
                'is_published' => true,
            ],
            [
                'title' => 'Timnas Indonesia U-23 Melaju ke Final Piala AFF 2026',
                'content' => '<p>Tim Nasional Indonesia U-23 berhasil melaju ke babak final Piala AFF U-23 2026 setelah mengalahkan Thailand dengan skor dramatis 3-2 dalam pertandingan yang berlangsung di Stadion Gelora Bung Karno.</p><p>Pertandingan yang disaksikan oleh 70.000 penonton ini berlangsung sengit sejak menit awal. Indonesia unggul cepat melalui gol Ramadhan Sananta di menit ke-12, namun Thailand berhasil menyamakan kedudukan sebelum turun minum.</p><p>Di babak kedua, Indonesia kembali memimpin melalui gol indah Marselino Ferdinan dari luar kotak penalti. Thailand tidak menyerah dan kembali menyamakan skor di menit ke-78.</p><p>Saat pertandingan tampaknya akan berlanjut ke babak perpanjangan waktu, pemain pengganti Hokky Caraka menjadi pahlawan dengan gol kemenangan di menit ke-90+3.</p><p>Pelatih Shin Tae-yong mengungkapkan kebanggaannya terhadap perjuangan para pemain. "Mereka bermain dengan hati dan pantang menyerah. Ini adalah kemenangan untuk seluruh rakyat Indonesia," ujarnya.</p>',
                'excerpt' => 'Garuda Muda mengalahkan Thailand 3-2 dalam laga dramatis di GBK, memastikan tiket ke final Piala AFF U-23 2026.',
                'category_id' => $sportCategory->id,
                'is_published' => true,
            ],
        ];

        foreach ($newsData as $data) {
            $data['slug'] = Str::slug($data['title']);
            $data['user_id'] = $admin->id;
            $data['published_at'] = now()->subDays(rand(1, 10));
            $data['views'] = rand(100, 5000);
            
            // Handle slug uniqueness
            $originalSlug = $data['slug'];
            $counter = 1;
            while (News::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            News::create($data);
        }

        // Create additional draft news
        News::create([
            'title' => 'Persiapan Indonesia Menuju Ekonomi Digital 2030',
            'slug' => Str::slug('Persiapan Indonesia Menuju Ekonomi Digital 2030'),
            'content' => 'Konten sedang dalam proses penulisan...',
            'excerpt' => 'Artikel ini masih dalam tahap draft dan akan segera dipublikasikan.',
            'user_id' => $admin->id,
            'category_id' => $businessCategory->id,
            'is_published' => false,
            'views' => 0,
        ]);
    }
}