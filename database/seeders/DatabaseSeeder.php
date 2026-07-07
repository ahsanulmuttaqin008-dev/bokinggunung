<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Gunung;
use App\Models\Jalur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clear tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Gunung::truncate();
        Jalur::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Users
        User::create([
            'username' => 'admin',
            'full_name' => 'Super Admin Basecamp',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'username' => 'pendaki1',
            'full_name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => 'pendaki'
        ]);

        // Gunung & Jalur di Indonesia
        $mountains = [
            // --- JAWA TIMUR ---
            [
                'nama' => 'Gunung Semeru',
                'wilayah' => 'Jawa Timur',
                'tarif' => 35000,
                'desc' => 'Gunung tertinggi di Pulau Jawa (3.676 mdpl) dengan puncaknya Mahameru.',
                'jalurs' => [
                    ['nama' => 'Ranu Pani', 'max' => 500]
                ]
            ],
            [
                'nama' => 'Gunung Arjuno',
                'wilayah' => 'Jawa Timur',
                'tarif' => 25000,
                'desc' => 'Gunung berapi istirahat (3.339 mdpl) yang terkenal dengan objek wisata alam dan sejarah.',
                'jalurs' => [
                    ['nama' => 'Tretes', 'max' => 300],
                    ['nama' => 'Purwosari', 'max' => 250],
                    ['nama' => 'Lawang', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Welirang',
                'wilayah' => 'Jawa Timur',
                'tarif' => 25000,
                'desc' => 'Sering didaki bersamaan dengan Arjuno (3.156 mdpl), terkenal dengan tambang belerang tradisional.',
                'jalurs' => [
                    ['nama' => 'Tretes', 'max' => 300]
                ]
            ],
            [
                'nama' => 'Gunung Raung',
                'wilayah' => 'Jawa Timur',
                'tarif' => 45000,
                'desc' => 'Gunung berapi aktif (3.344 mdpl) dengan kaldera kering terbesar di Pulau Jawa dan trek paling ekstrem.',
                'jalurs' => [
                    ['nama' => 'Kalibaru', 'max' => 100],
                    ['nama' => 'Sumber Wringin', 'max' => 100]
                ]
            ],
            [
                'nama' => 'Gunung Argopuro',
                'wilayah' => 'Jawa Timur',
                'tarif' => 30000,
                'desc' => 'Memiliki trek pendakian terpanjang di Pulau Jawa (3.088 mdpl) dengan ikon Danau Taman Hidup.',
                'jalurs' => [
                    ['nama' => 'Baderan', 'max' => 150],
                    ['nama' => 'Bremi', 'max' => 150]
                ]
            ],
            [
                'nama' => 'Gunung Penanggungan',
                'wilayah' => 'Jawa Timur',
                'tarif' => 15000,
                'desc' => 'Sering disebut miniatur Semeru (1.653 mdpl), kaya akan peninggalan situs sejarah.',
                'jalurs' => [
                    ['nama' => 'Tamiajeng', 'max' => 500],
                    ['nama' => 'Jolotundo', 'max' => 300]
                ]
            ],
            
            // --- JAWA TENGAH ---
            [
                'nama' => 'Gunung Slamet',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 30000,
                'desc' => 'Gunung tertinggi di Jawa Tengah (3.428 mdpl), terkenal dengan trek yang panjang dan menantang.',
                'jalurs' => [
                    ['nama' => 'Bambangan', 'max' => 400],
                    ['nama' => 'Guci', 'max' => 300],
                    ['nama' => 'Dipajaya', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Merbabu',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 25000,
                'desc' => 'Gunung api bertipe Strato (3.142 mdpl) yang sangat populer dengan sabana luas yang indah.',
                'jalurs' => [
                    ['nama' => 'Selo', 'max' => 400],
                    ['nama' => 'Suwanting', 'max' => 250],
                    ['nama' => 'Wekas', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Lawu',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 25000,
                'desc' => 'Terletak di perbatasan Jatim dan Jateng (3.265 mdpl), terkenal dengan warung tertinggi (Warung Mbok Yem).',
                'jalurs' => [
                    ['nama' => 'Cemoro Sewu', 'max' => 500],
                    ['nama' => 'Cemoro Kandang', 'max' => 400],
                    ['nama' => 'Candi Cetho', 'max' => 300]
                ]
            ],
            [
                'nama' => 'Gunung Sumbing',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 25000,
                'desc' => 'Gunung tertinggi kedua di Jawa Tengah (3.371 mdpl) setelah Gunung Slamet.',
                'jalurs' => [
                    ['nama' => 'Garung', 'max' => 300],
                    ['nama' => 'Bowan', 'max' => 150]
                ]
            ],
            [
                'nama' => 'Gunung Sindoro',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 25000,
                'desc' => 'Gunung volkano aktif (3.136 mdpl) yang posisinya berdekatan dengan Gunung Sumbing.',
                'jalurs' => [
                    ['nama' => 'Kledung', 'max' => 350],
                    ['nama' => 'Alang-Alang Sewu', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Prau',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 20000,
                'desc' => 'Terletak di kawasan Dataran Tinggi Dieng (2.590 mdpl), terkenal dengan pemandangan golden sunrise.',
                'jalurs' => [
                    ['nama' => 'Patak Banteng', 'max' => 600],
                    ['nama' => 'Dieng', 'max' => 300]
                ]
            ],
            [
                'nama' => 'Gunung Andong',
                'wilayah' => 'Jawa Tengah',
                'tarif' => 15000,
                'desc' => 'Gunung ramah pemula (1.463 mdpl) dengan pemandangan 360 derajat yang memukau.',
                'jalurs' => [
                    ['nama' => 'Sawit', 'max' => 500]
                ]
            ],
            
            // --- JAWA BARAT ---
            [
                'nama' => 'Gunung Ceremai',
                'wilayah' => 'Jawa Barat',
                'tarif' => 35000,
                'desc' => 'Gunung tertinggi di Jawa Barat (3.078 mdpl) dengan kawah kembar yang eksotis.',
                'jalurs' => [
                    ['nama' => 'Apuy', 'max' => 300],
                    ['nama' => 'Palutungan', 'max' => 300],
                    ['nama' => 'Linggarjati', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Gede',
                'wilayah' => 'Jawa Barat',
                'tarif' => 29000,
                'desc' => 'Berada di kawasan Taman Nasional Gede Pangrango (2.958 mdpl), favorit pendaki asal Jabodetabek.',
                'jalurs' => [
                    ['nama' => 'Cibodas', 'max' => 300],
                    ['nama' => 'Putri', 'max' => 300]
                ]
            ],
            [
                'nama' => 'Gunung Pangrango',
                'wilayah' => 'Jawa Barat',
                'tarif' => 29000,
                'desc' => 'Bersebelahan dengan Gunung Gede (3.019 mdpl) dengan ikon Lembah Mandalawangi.',
                'jalurs' => [
                    ['nama' => 'Cibodas', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Cikuray',
                'wilayah' => 'Jawa Barat',
                'tarif' => 25000,
                'desc' => 'Gunung tertinggi keempat di Jabar (2.821 mdpl) yang terkenal dengan sebutan "lautan awan".',
                'jalurs' => [
                    ['nama' => 'Pemancar', 'max' => 350],
                    ['nama' => 'Tapak Geurot', 'max' => 200]
                ]
            ],
            [
                'nama' => 'Gunung Papandayan',
                'wilayah' => 'Jawa Barat',
                'tarif' => 30000,
                'desc' => 'Gunung berapi (2.665 mdpl) dengan padang edelweis Tegal Alun dan Hutan Mati yang instagenic.',
                'jalurs' => [
                    ['nama' => 'Camp David', 'max' => 500]
                ]
            ],
            [
                'nama' => 'Gunung Salak',
                'wilayah' => 'Jawa Barat',
                'tarif' => 25000,
                'desc' => 'Terkenal dengan rimbunnya hutan hujan tropis (2.211 mdpl) dan memiliki banyak puncak.',
                'jalurs' => [
                    ['nama' => 'Cidahu', 'max' => 250],
                    ['nama' => 'Pasir Reungit', 'max' => 200]
                ]
            ],

            // --- LUAR JAWA ---
            [
                'nama' => 'Gunung Rinjani',
                'wilayah' => 'Nusa Tenggara Barat',
                'tarif' => 45000,
                'desc' => 'Gunung berapi tertinggi kedua di Indonesia (3.726 mdpl), terkenal dengan Danau Segara Anak.',
                'jalurs' => [
                    ['nama' => 'Sembalun', 'max' => 300],
                    ['nama' => 'Senaru', 'max' => 200],
                    ['nama' => 'Torean', 'max' => 150]
                ]
            ],
            [
                'nama' => 'Gunung Kerinci',
                'wilayah' => 'Jambi',
                'tarif' => 30000,
                'desc' => 'Gunung berapi tertinggi di Indonesia (3.805 mdpl), terletak di Pegunungan Bukit Barisan.',
                'jalurs' => [
                    ['nama' => 'Kersik Tuo', 'max' => 250]
                ]
            ],
            [
                'nama' => 'Gunung Batur',
                'wilayah' => 'Bali',
                'tarif' => 20000,
                'desc' => 'Gunung berapi aktif di Bali (1.717 mdpl) yang sangat populer untuk wisata mendaki singkat melihat sunrise.',
                'jalurs' => [
                    ['nama' => 'Toya Bungkah', 'max' => 500]
                ]
            ],
            [
                'nama' => 'Gunung Agung',
                'wilayah' => 'Bali',
                'tarif' => 50000,
                'desc' => 'Gunung tertinggi di pulau Bali (3.142 mdpl) dan sangat disucikan oleh masyarakat lokal.',
                'jalurs' => [
                    ['nama' => 'Pasar Agung', 'max' => 150],
                    ['nama' => 'Besakih', 'max' => 150]
                ]
            ],
            [
                'nama' => 'Gunung Latimojong',
                'wilayah' => 'Sulawesi Selatan',
                'tarif' => 35000,
                'desc' => 'Gunung tertinggi di Sulawesi (3.478 mdpl) dengan puncaknya bernama Rante Mario.',
                'jalurs' => [
                    ['nama' => 'Karangan', 'max' => 100]
                ]
            ]
        ];

        foreach ($mountains as $m) {
            $gunung = Gunung::create([
                'nama_gunung' => $m['nama'],
                'wilayah' => $m['wilayah'],
                'tarif_dasar' => $m['tarif'],
                'deskripsi' => $m['desc']
            ]);

            foreach ($m['jalurs'] as $j) {
                Jalur::create([
                    'id_gunung' => $gunung->id_gunung,
                    'nama_jalur' => $j['nama'],
                    'kapasitas_max' => $j['max']
                ]);
            }
        }
    }
}
