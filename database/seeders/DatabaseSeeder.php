<?php

namespace Database\Seeders;

use App\Models\AboutHighlight;
use App\Models\AboutSection;
use App\Models\Client;
use App\Models\CtaSection;
use App\Models\FooterInfo;
use App\Models\HeroSection;
use App\Models\Location;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin Morasha',
            'email' => 'admin@morasha.co.id',
            'password' => Hash::make('password'),
        ]);

        // Hero Section
        HeroSection::create([
            'headline' => 'Membangun Infrastruktur Masa Depan',
            'subheadline' => 'PT. Morasha Inti Shabira - Mitra terpercaya dalam konstruksi sipil dan telekomunikasi.',
            'cta_1_text' => 'Hubungi Kami',
            'cta_1_link' => '#contact',
            'cta_2_text' => 'Lihat Layanan',
            'cta_2_link' => '#services',
        ]);

        // About Section
        AboutSection::create([
            'title' => 'Dedikasi, Kualitas, dan Inovasi',
            'description' => '<p>PT. Morasha Inti Shabira adalah perusahaan yang bergerak di bidang konstruksi dan telekomunikasi. Kami berkomitmen untuk memberikan layanan terbaik dengan standar keselamatan dan kualitas tinggi. Dengan tim profesional yang berpengalaman, kami siap menjawab tantangan infrastruktur modern.</p><br><p>Visi kami adalah menjadi kontraktor terkemuka yang berkontribusi pada pembangunan nasional melalui solusi konstruksi yang berkelanjutan dan teknologi telekomunikasi terdepan.</p>',
        ]);

        // About Highlights
        AboutHighlight::create([
           'title' => 'Profesional',
           'description' => 'Didukung oleh tenaga ahli bersertifikat dan berpengalaman di bidangnya.',
           'sort_order' => 1
        ]);
        AboutHighlight::create([
           'title' => 'Tepat Waktu',
           'description' => 'Komitmen penyelesaian proyek sesuai jadwal yang disepakati.',
           'sort_order' => 2
        ]);
        AboutHighlight::create([
           'title' => 'Kualitas Terjamin',
           'description' => 'Menggunakan material terbaik dan standar operasional yang ketat.',
           'sort_order' => 3
        ]);
        AboutHighlight::create([
           'title' => 'Inovatif',
           'description' => 'Terus mengadopsi teknologi terbaru dalam konstruksi dan telekomunikasi.',
           'sort_order' => 4
        ]);

        // Services
        Service::create([
            'name' => 'Konstruksi Sipil',
            'description' => 'Pembangunan gedung, jalan, jembatan, dan infrastruktur publik dengan standar kualitas tinggi.',
            'sort_order' => 1
        ]);
        Service::create([
            'name' => 'Infrastruktur Telekomunikasi',
            'description' => 'Pemasangan menara BTS, fiber optic, dan maintenance jaringan telekomunikasi.',
            'sort_order' => 2
        ]);
        Service::create([
            'name' => 'Mechanical & Electrical',
            'description' => 'Instalasi sistem kelistrikan, perpipaan, dan tata udara untuk gedung komersial dan industri.',
            'sort_order' => 3
        ]);
        Service::create([
            'name' => 'Perawatan Gedung',
            'description' => 'Layanan maintenance rutin untuk menjaga performa dan keandalan bangunan Anda.',
            'sort_order' => 4
        ]);
        Service::create([
            'name' => 'Desain & Arsitektur',
            'description' => 'Perencanaan dan perancangan bangunan yang estetis, fungsional, dan efisien.',
            'sort_order' => 5
        ]);
        Service::create([
            'name' => 'Pengadaan Material',
            'description' => 'Supply material konstruksi berkualitas untuk mendukung kelancaran proyek.',
            'sort_order' => 6
        ]);

        // Portfolios
        $p1 = Portfolio::create([
            'title' => 'Pembangunan Menara BTS Jawa Barat',
            'category' => 'Telekomunikasi',
            'location' => 'Bandung & Sekitarnya',
            'year' => '2025',
            'description' => '<p>Pembangunan 20 site menara BTS untuk memperluas jangkauan jaringan 5G di wilayah Jawa Barat.</p>',
            'sort_order' => 1
        ]);
        
        $p2 = Portfolio::create([
            'title' => 'Renovasi Gedung Perkantoran Sudirman',
            'category' => 'Konstruksi',
            'location' => 'Jakarta Pusat',
            'year' => '2024',
            'description' => '<p>Revitalisasi total area lobby dan ruang kerja dengan konsep modern green building.</p>',
            'sort_order' => 2
        ]);

        $p3 = Portfolio::create([
            'title' => 'Instalasi Fiber Optik Cluster Perumahan',
            'category' => 'Telekomunikasi',
            'location' => 'Tangerang Selatan',
            'year' => '2024',
            'description' => '<p>Pemasangan jaringan fiber optik bawah tanah (FTTH) untuk 500 unit rumah.</p>',
            'sort_order' => 3
        ]);

        // Clients
        Client::create(['name' => 'Telkomsel', 'logo' => 'clients/sample.png', 'sort_order' => 1]);
        Client::create(['name' => 'Indosat Ooredoo', 'logo' => 'clients/sample.png', 'sort_order' => 2]);
        Client::create(['name' => 'XL Axiata', 'logo' => 'clients/sample.png', 'sort_order' => 3]);
        Client::create(['name' => 'Wika Gedung', 'logo' => 'clients/sample.png', 'sort_order' => 4]);
        Client::create(['name' => 'PP Presisi', 'logo' => 'clients/sample.png', 'sort_order' => 5]);

        // Locations
        Location::create([
            'name' => 'Kantor Pusat',
            'address' => 'Jl. Raya Pasar Minggu No. 123, Jakarta Selatan',
            'city' => 'Jakarta',
            'latitude' => -6.284105,
            'longitude' => 106.827668,
        ]);
         Location::create([
            'name' => 'Cabang Bandung',
            'address' => 'Jl. Soekarno Hatta No. 45, Bandung',
            'city' => 'Bandung',
            'latitude' => -6.942918,
            'longitude' => 107.643338,
        ]);

        // CTA
        CtaSection::create([
            'title' => 'Wujudkan Proyek Impian Anda Bersama Kami',
            'description' => 'Tim kami siap memberikan solusi teknis terbaik dengan estimasi biaya yang efisien.',
            'button_text' => 'Konsultasi Gratis',
            'button_link' => 'https://wa.me/6281234567890',
        ]);

        // Footer Info
        FooterInfo::create([
            'company_name' => 'PT. Morasha Inti Shabira',
            'address' => 'Jl. Raya Pasar Minggu No. 123, Jakarta Selatan, 12520, Indonesia',
            'email' => 'info@morasha.co.id',
            'phone' => '+62 21 7890 1234',
            'phone' => '+62 21 7890 1234',
            'social_media' => [
                [
                    'platform' => 'Facebook',
                    'url' => 'https://facebook.com',
                    'icon' => 'social-icons/facebook.svg' // Placeholder
                ],
                [
                    'platform' => 'Instagram',
                    'url' => 'https://instagram.com',
                    'icon' => 'social-icons/instagram.svg' // Placeholder
                ],
                [
                    'platform' => 'LinkedIn',
                    'url' => 'https://linkedin.com',
                    'icon' => 'social-icons/linkedin.svg' // Placeholder
                ]
            ]
        ]);

        // Settings
        SiteSetting::create(['key' => 'site_title', 'value' => 'PT. Morasha Inti Shabira - General Contractor']);
        SiteSetting::create(['key' => 'site_description', 'value' => 'Company Profile Website PT. Morasha Inti Shabira']);
        SiteSetting::create(['key' => 'logo', 'value' => null]); // Will use text logo if null
    }
}
