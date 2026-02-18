<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destination;
use App\Models\Category;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $pantai   = Category::where('name', 'Pantai')->first();
        $alam     = Category::where('name', 'Alam')->first();
        $budaya   = Category::where('name', 'Budaya')->first();
        $kuliner  = Category::where('name', 'Kuliner')->first();
        $diving   = Category::where('name', 'Diving')->first(); // baru bila ada kategori

        Destination::insert([
            // EXISTING (dirapikan)
            [
                'name' => 'Pantai Bonesialla',
                'description' => 'Pantai berpasir putih dengan terumbu karang di pesisir Lembang Baji, cocok untuk berenang dan melihat sunset.',
                'location' => 'Desa Lembang Baji',
                'category_id' => $pantai?->id,
                'ticket_price' => 'Gratis / lokal',
                'open_time' => '06:00 - 18:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.371820,
                'longitude' => 120.548210,
            ],
            [
                'name' => 'Teluk Kampe',
                'description' => 'Teluk alami yang menyuguhkan pemandangan laut lepas dan perahu lokal, populer sebagai spot foto senja.',
                'location' => 'Desa Teluk Kampe',
                'category_id' => $alam?->id,
                'ticket_price' => 'Gratis',
                'open_time' => '06:00 - 18:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.362440,
                'longitude' => 120.561300,

            ],
            [
                'name' => 'Pelabuhan Jampea (Kembang Ragi)',
                'description' => 'Pelabuhan utama yang menghubungkan Pulau Jampea dengan Selayar dan pulau lain — lokasi logistik perjalanan.',
                'location' => 'Desa Kembang Ragi',
                'category_id' => $alam?->id,
                'ticket_price' => null,
                'open_time' => 'Jadwal feri bervariasi',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.383950,
                'longitude' => 120.532780,

            ],
            // NEW DESTINATIONS
            [
                'name' => 'Pantai Sengkerang',
                'description' => 'Pantai pasir halus yang tenang, ideal untuk piknik keluarga dan berenang dangkal.',
                'location' => 'Desa Sengkerang',
                'category_id' => $pantai?->id,
                'ticket_price' => 'Gratis',
                'open_time' => '06:00 - 18:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.396880,
                'longitude' => 120.517450,
            ],
            [
                'name' => 'Spot Diving Karang Mahkota',
                'description' => 'Lokasi diving dengan formasi karang beragam dan banyak ikan tropis — direkomendasikan untuk dive berpengalaman.',
                'location' => 'Pesisir Utara Jampea',
                'category_id' => $diving?->id,
                'ticket_price' => 'Tergantung operator diving',
                'open_time' => 'Pagi sampai sore',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.345760,
                'longitude' => 120.567890,
            ],
            [
                'name' => 'Bukit Panjua',
                'description' => 'Bukit pandang tinggi yang memberikan panorama 360° Pulau Jampea dari ketinggian.',
                'location' => 'Desa Panjua',
                'category_id' => $alam?->id,
                'ticket_price' => null,
                'open_time' => '06:00 - 18:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.361530,
                'longitude' => 120.523610,

            ],
            [
                'name' => 'Air Terjun Taloa',
                'description' => 'Air terjun kecil di bagian tengah pulau dengan jalur trekking sederhana — cocok sebagai tujuan alam alami.',
                'location' => 'Hutan Taloa',
                'category_id' => $alam?->id,
                'ticket_price' => 'Gratis',
                'open_time' => '08:00 - 16:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.377420,
                'longitude' => 120.506340,

            ],
            [
                'name' => 'Puncak Batu Rigi',
                'description' => 'Titik tertinggi di Jampea yang memberikan pemandangan sunrise dan landscape pulau yang luas.',
                'location' => 'Desa Rigi',
                'category_id' => $alam?->id,
                'ticket_price' => null,
                'open_time' => '05:30 - 17:30',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.349990,
                'longitude' => 120.520880,
            ],
            [
                'name' => 'Desa Adat Panaikang',
                'description' => 'Desa tradisional penduduk Jampea yang mempertahankan adat istiadat lokal, rumah tradisional, dan kerajinan.',
                'location' => 'Panaikang',
                'category_id' => $budaya?->id,
                'ticket_price' => null,
                'open_time' => 'Sehari penuh',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.394320,
                'longitude' => 120.542150,
            ],
            [
                'name' => 'Warung Ikan Bakar Pesisir',
                'description' => 'Warung lokal yang menyajikan hasil laut segar — ikan bakar khas Jampea dengan sambal lokal.',
                'location' => 'Desa Lembang Baji',
                'category_id' => $kuliner?->id,
                'ticket_price' => null,
                'open_time' => '10:00 - 22:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.372200,
                'longitude' => 120.549100,
            ],
            [
                'name' => 'Taman Pantai Baji',
                'description' => 'Area publik tepi laut yang sering digunakan warga lokal sebagai tempat olahraga pagi sambil menikmati pemandangan laut.',
                'location' => 'Lembang Baji',
                'category_id' => $alam?->id,
                'ticket_price' => 'Gratis',
                'open_time' => '05:00 - 19:00',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.368410,
                'longitude' => 120.546300,
            ],
            [
                'name' => 'Spot Memancing Batu Tengah',
                'description' => 'Area batu karang di pesisir tengah Jampea yang populer sebagai titik memancing lokal dan sore hari.',
                'location' => 'Pesisir Tengah Jampea',
                'category_id' => $alam?->id,
                'ticket_price' => 'Gratis',
                'open_time' => 'Sehari penuh',
                'created_at' => now(),
                'updated_at' => now(),
                'latitude' => -7.381770,
                'longitude' => 120.558920,
                
            ],
        ]);
    }
}
