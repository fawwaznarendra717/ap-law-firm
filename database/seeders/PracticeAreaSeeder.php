<?php

namespace Database\Seeders;

use App\Models\PracticeArea;
use Illuminate\Database\Seeder;

class PracticeAreaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'code' => '01',
                'title' => 'Hukum Korporasi & Bisnis',
                'slug' => 'korporasi',
                'summary' => 'Pendampingan legalitas pendirian badan usaha, tata kelola perusahaan, dan kepatuhan regulasi harian.',
                'description' => 'Kami mendampingi pemilik usaha dan manajemen dalam menyusun fondasi hukum perusahaan agar operasional berjalan tertib dan terukur.',
                'scopes' => implode("\n", [
                    'Pendirian PT, CV, dan perubahan anggaran dasar',
                    'Penyusunan perjanjian pemegang saham',
                    'Kepatuhan perizinan berusaha (OSS & regulasi sektoral)',
                    'Konsultasi tata kelola dan risiko hukum operasional',
                ]),
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => '02',
                'title' => 'Kontrak & Transaksi Komersial',
                'slug' => 'kontrak',
                'summary' => 'Penyusunan, penelaahan, dan negosiasi perjanjian kerja sama agar hak serta kewajiban tiap pihak tertulis jelas.',
                'description' => 'Setiap perjanjian bisnis dirancang berdasarkan kebutuhan transaksi nyata guna meminimalkan potensi tafsir ganda dan sengketa di kemudian hari.',
                'scopes' => implode("\n", [
                    'Perjanjian kerja sama, distribusi, dan kemitraan',
                    'Review dan revisi kontrak vendor atau klien',
                    'Perjanjian sewa-menyewa komersial dan jual beli aset',
                    'Pendampingan proses negosiasi kontrak',
                ]),
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => '03',
                'title' => 'Hukum Ketenagakerjaan',
                'slug' => 'ketenagakerjaan',
                'summary' => 'Pengaturan hubungan kerja, peraturan perusahaan, dan penyelesaian perselisihan industrial secara tertib.',
                'description' => 'Membantu perusahaan menjaga hubungan kerja yang selaras dengan ketentuan perundang-undangan ketenagakerjaan yang berlaku.',
                'scopes' => implode("\n", [
                    'Penyusunan PKWT, PKWTT, dan perjanjian kerahasiaan',
                    'Peraturan perusahaan dan standar prosedur internal',
                    'Pendampingan bipartit dan tripartit',
                    'Mitigasi prosedur pemutusan hubungan kerja',
                ]),
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => '04',
                'title' => 'Penyelesaian Sengketa & Litigasi',
                'slug' => 'sengketa',
                'summary' => 'Penanganan sengketa perdata maupun komersial melalui jalur negosiasi, mediasi, hingga pendampingan di pengadilan.',
                'description' => 'Kami memprioritaskan analisis hukum yang realistis dan strategi penyelesaian yang proporsional sesuai kepentingan hukum klien.',
                'scopes' => implode("\n", [
                    'Analisis posisi hukum dan somasi tertulis',
                    'Mediasi dan negosiasi penyelesaian di luar pengadilan',
                    'Pendampingan perkara perdata dan niaga',
                    'Koordinasi strategi pembuktian dan dokumen perkara',
                ]),
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            PracticeArea::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}