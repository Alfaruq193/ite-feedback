<?php

namespace Database\Seeders;

use App\Enums\DeviceType;
use App\Models\Department;
use App\Models\DeviceCategory;
use App\Models\ItFeedback;
use App\Models\Location;
use App\Models\ProblemCategory;
use App\Models\QrToken;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@company.local'],
            [
                'name' => 'Admin IT',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $departments = [];

        if (! Department::query()->exists()) {
            $departmentNames = [
                'Finance & Accounting',
                'HRD',
                'Operasional',
                'Umum',
                'IT',
                'Procurement',
            ];

            foreach ($departmentNames as $name) {
                $departments[$name] = Department::query()->create(['name' => $name]);
            }
        } else {
            $departments = Department::query()->get()->keyBy('name')->all();
        }

        $locations = [];

        if (! Location::query()->exists()) {
            $locationNames = [
                'Head Office',
                'Site Office',
                'Workshop',
                'Gudang',
            ];

            foreach ($locationNames as $name) {
                $locations[$name] = Location::query()->create(['name' => $name]);
            }
        } else {
            $locations = Location::query()->get()->keyBy('name')->all();
        }

        $deviceCategories = [];

        if (! DeviceCategory::query()->exists()) {
            $deviceDefinitions = [
                ['name' => DeviceType::Laptop->value, 'is_other' => false],
                ['name' => DeviceType::PcDesktop->value, 'is_other' => false],
                ['name' => DeviceType::PrinterScanner->value, 'is_other' => false],
                ['name' => DeviceType::JaringanWifi->value, 'is_other' => false],
                ['name' => DeviceType::HpTablet->value, 'is_other' => false],
                ['name' => DeviceType::Lainnya->value, 'is_other' => true],
            ];

            foreach ($deviceDefinitions as $deviceDef) {
                $deviceCategories[$deviceDef['name']] = DeviceCategory::query()->create($deviceDef);
            }
        } else {
            if (! DeviceCategory::query()->where('is_other', true)->exists()) {
                DeviceCategory::query()->create([
                    'name' => DeviceType::Lainnya->value,
                    'is_other' => true,
                ]);
            }

            $deviceCategories = DeviceCategory::query()->get()->keyBy('name')->all();
        }

        $categories = [];

        if (! ProblemCategory::query()->exists()) {
            $categoryDefinitions = [
                [
                    'group_name' => 'Jaringan',
                    'symptom_label' => 'WiFi Putus / Tidak Bisa Connect',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop', 'Jaringan/WiFi', 'HP/Tablet'],
                ],
                [
                    'group_name' => 'Jaringan',
                    'symptom_label' => 'VPN Kantor Tidak Bisa Terhubung',
                    'is_self_solvable' => false,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop', 'Jaringan/WiFi'],
                ],
                [
                    'group_name' => 'Akun & Akses',
                    'symptom_label' => 'Lupa Password Email / Akun',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop', 'HP/Tablet'],
                ],
                [
                    'group_name' => 'Akun & Akses',
                    'symptom_label' => 'Akses Folder Shared / ERP Terkunci',
                    'is_self_solvable' => false,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop'],
                ],
                [
                    'group_name' => 'Software',
                    'symptom_label' => 'Aplikasi Error / Force Close',
                    'is_self_solvable' => false,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop', 'HP/Tablet'],
                ],
                [
                    'group_name' => 'Software',
                    'symptom_label' => 'Update / Instalasi Aplikasi Standar',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop'],
                ],
                [
                    'group_name' => 'Printer',
                    'symptom_label' => 'Printer Macet / Paper Jam',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Printer/Scanner'],
                ],
                [
                    'group_name' => 'Printer',
                    'symptom_label' => 'Printer Tidak Terdeteksi / Offline',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Printer/Scanner'],
                ],
                [
                    'group_name' => 'Hardware',
                    'symptom_label' => 'Laptop / PC Lambat (Hang)',
                    'is_self_solvable' => true,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop'],
                ],
                [
                    'group_name' => 'Hardware',
                    'symptom_label' => 'Layar / Keyboard / Baterai Bermasalah',
                    'is_self_solvable' => false,
                    'is_other' => false,
                    'devices' => ['Laptop', 'PC Desktop'],
                ],
                [
                    'group_name' => 'Lainnya',
                    'symptom_label' => 'Lainnya (Tidak Ada di Daftar)',
                    'is_self_solvable' => false,
                    'is_other' => true,
                    'devices' => [],
                ],
            ];

            foreach ($categoryDefinitions as $definition) {
                $category = ProblemCategory::query()->create([
                    'group_name' => $definition['group_name'],
                    'symptom_label' => $definition['symptom_label'],
                    'is_self_solvable' => $definition['is_self_solvable'],
                    'is_other' => $definition['is_other'],
                ]);

                $deviceIds = array_values(array_filter(array_map(
                    static fn (string $deviceName): ?int => $deviceCategories[$deviceName]->id ?? null,
                    $definition['devices'],
                )));
                $category->deviceCategories()->sync($deviceIds);

                $categories[$definition['symptom_label']] = $category;
            }
        } else {
            if (! ProblemCategory::query()->where('is_other', true)->exists()) {
                ProblemCategory::query()->create([
                    'group_name' => 'Lainnya',
                    'symptom_label' => 'Lainnya (Tidak Ada di Daftar)',
                    'is_self_solvable' => false,
                    'is_other' => true,
                ]);
            }

            $categories = ProblemCategory::query()->get()->keyBy('symptom_label')->all();
        }

        $activeToken = QrToken::query()->active()->first();

        if ($activeToken === null) {
            $activeToken = QrToken::query()->create([
                'token' => Str::random(40),
                'is_active' => true,
                'created_by' => 'Admin IT',
                'created_at' => now()->subDays(14),
            ]);
        }

        if (ItFeedback::query()->exists()) {
            return;
        }

        if (! isset($departments['Finance & Accounting'], $locations['Head Office'], $categories['Lainnya (Tidak Ada di Daftar)'])) {
            return;
        }

        $otherCategory = $categories['Lainnya (Tidak Ada di Daftar)'];

        $seedRecords = [
            // 4 unverified "Lainnya" rows
            [
                'employee_name' => 'Budi Santoso',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Keyboard laptop tiba-tiba tidak merespon tombol spacebar saat input jurnal',
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Teknisi datang cepat dan ramah, sementara dipinjamkan keyboard eksternal.',
                'hours_ago' => 2,
            ],
            [
                'employee_name' => 'Nadia Kusuma',
                'department' => 'HRD',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Kamera webcam laptop tidak terdeteksi saat interview online Zoom',
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Sudah diperbaiki sebelum jadwal interview dimulai.',
                'hours_ago' => 6,
            ],
            [
                'employee_name' => 'Wahyu Pratama',
                'department' => 'Operasional',
                'location' => 'Workshop',
                'device_type' => DeviceType::HpTablet->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Barcode scanner tablet operasional gagal sinkronisasi ke server stok',
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => 'Mohon dibuatkan panduan restart aplikasi scanner di workshop.',
                'hours_ago' => 18,
            ],
            [
                'employee_name' => 'Rina Marlina',
                'department' => 'Procurement',
                'location' => 'Gudang',
                'device_type' => DeviceType::PcDesktop->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Port USB depan PC gudang tidak membaca flashdisk pengadaan',
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => null,
                'hours_ago' => 30,
            ],

            // 2 verified "Lainnya" rows (mapped to real verified_category_id)
            [
                'employee_name' => 'Dedi Kurniawan',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::JaringanWifi->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Internet lantai 4 sering putus sambung saat upload laporan pajak',
                'verified_category' => 'WiFi Putus / Tidak Bisa Connect',
                'satisfaction_score' => 3,
                'additional_notes' => 'Setelah access point di-reset koneksi stabil kembali.',
                'hours_ago' => 42,
            ],
            [
                'employee_name' => 'Lestari Wulandari',
                'department' => 'HRD',
                'location' => 'Site Office',
                'device_type' => DeviceType::PrinterScanner->value,
                'category' => 'Lainnya (Tidak Ada di Daftar)',
                'other_problem_desc' => 'Kertas sering menyangkut saat cetak kontrak karyawan baru',
                'verified_category' => 'Printer Macet / Paper Jam',
                'satisfaction_score' => 3,
                'additional_notes' => 'Roller printer dibersihkan dan langsung lancar.',
                'hours_ago' => 55,
            ],

            // 19 standard feedback rows across departments, locations, devices & last 14 days
            [
                'employee_name' => 'Siti Aminah',
                'department' => 'HRD',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Lupa Password Email / Akun',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Reset password cepat kurang dari 5 menit.',
                'hours_ago' => 3,
            ],
            [
                'employee_name' => 'Rian Hidayat',
                'department' => 'Operasional',
                'location' => 'Workshop',
                'device_type' => DeviceType::PrinterScanner->value,
                'category' => 'Printer Macet / Paper Jam',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => 'Sudah bisa cetak surat jalan lagi.',
                'hours_ago' => 8,
            ],
            [
                'employee_name' => 'Eko Prasetyo',
                'department' => 'Umum',
                'location' => 'Gudang',
                'device_type' => DeviceType::PcDesktop->value,
                'category' => 'WiFi Putus / Tidak Bisa Connect',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Pelayanan sangat membantu.',
                'hours_ago' => 14,
            ],
            [
                'employee_name' => 'Diana Putri',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Aplikasi Error / Force Close',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => 'Aplikasi akuntansi sudah normal setelah patch.',
                'hours_ago' => 26,
            ],
            [
                'employee_name' => 'Agus Setiawan',
                'department' => 'Operasional',
                'location' => 'Site Office',
                'device_type' => DeviceType::JaringanWifi->value,
                'category' => 'WiFi Putus / Tidak Bisa Connect',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => null,
                'hours_ago' => 38,
            ],
            [
                'employee_name' => 'Fitri Handayani',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Lupa Password Email / Akun',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Terima kasih tim IT.',
                'hours_ago' => 50,
            ],
            [
                'employee_name' => 'Hendra Wijaya',
                'department' => 'Procurement',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'VPN Kantor Tidak Bisa Terhubung',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => 'Sertifikat VPN sudah diperbarui.',
                'hours_ago' => 64,
            ],
            [
                'employee_name' => 'Mega Sari',
                'department' => 'HRD',
                'location' => 'Head Office',
                'device_type' => DeviceType::PrinterScanner->value,
                'category' => 'Printer Tidak Terdeteksi / Offline',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Driver printer dipasang ulang dan langsung konek.',
                'hours_ago' => 78,
            ],
            [
                'employee_name' => 'Fajar Nugroho',
                'department' => 'Operasional',
                'location' => 'Site Office',
                'device_type' => DeviceType::PcDesktop->value,
                'category' => 'Laptop / PC Lambat (Hang)',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Cache dibersihkan dan startup dirapikan, jauh lebih cepat.',
                'hours_ago' => 92,
            ],
            [
                'employee_name' => 'Yuni Astuti',
                'department' => 'Umum',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Update / Instalasi Aplikasi Standar',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'PDF editor & Office sudah terpasang.',
                'hours_ago' => 110,
            ],
            [
                'employee_name' => 'Andi Saputra',
                'department' => 'Operasional',
                'location' => 'Workshop',
                'device_type' => DeviceType::JaringanWifi->value,
                'category' => 'WiFi Putus / Tidak Bisa Connect',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 1,
                'additional_notes' => 'Sinyal WiFi di sudut bengkel masih agak lemah saat jam sibuk.',
                'hours_ago' => 128,
            ],
            [
                'employee_name' => 'Dewi Anggraini',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::PcDesktop->value,
                'category' => 'Akses Folder Shared / ERP Terkunci',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Hak akses folder laporan bulanan sudah terbuka.',
                'hours_ago' => 144,
            ],
            [
                'employee_name' => 'Taufik Rahman',
                'department' => 'IT',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Layar / Keyboard / Baterai Bermasalah',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Penggantian baterai berjalan lancar.',
                'hours_ago' => 165,
            ],
            [
                'employee_name' => 'Putri Rahmawati',
                'department' => 'Procurement',
                'location' => 'Gudang',
                'device_type' => DeviceType::PrinterScanner->value,
                'category' => 'Printer Macet / Paper Jam',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => null,
                'hours_ago' => 185,
            ],
            [
                'employee_name' => 'Bambang Hermawan',
                'department' => 'Umum',
                'location' => 'Site Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Lupa Password Email / Akun',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Respon cepat dan jelas.',
                'hours_ago' => 210,
            ],
            [
                'employee_name' => 'Intan Permata',
                'department' => 'Finance & Accounting',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Laptop / PC Lambat (Hang)',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 2,
                'additional_notes' => 'Perlu pertimbangan upgrade RAM untuk olah Excel besar.',
                'hours_ago' => 235,
            ],
            [
                'employee_name' => 'Rizky Ramadhan',
                'department' => 'Operasional',
                'location' => 'Gudang',
                'device_type' => DeviceType::HpTablet->value,
                'category' => 'WiFi Putus / Tidak Bisa Connect',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Koneksi tablet gudang kembali normal.',
                'hours_ago' => 260,
            ],
            [
                'employee_name' => 'Kartika Sari',
                'department' => 'HRD',
                'location' => 'Head Office',
                'device_type' => DeviceType::Laptop->value,
                'category' => 'Aplikasi Error / Force Close',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 1,
                'additional_notes' => 'Aplikasi absensi sempat error dua kali sebelum akhirnya stabil.',
                'hours_ago' => 290,
            ],
            [
                'employee_name' => 'Yusuf Maulana',
                'department' => 'Procurement',
                'location' => 'Site Office',
                'device_type' => DeviceType::PcDesktop->value,
                'category' => 'Lupa Password Email / Akun',
                'other_problem_desc' => null,
                'verified_category' => null,
                'satisfaction_score' => 3,
                'additional_notes' => 'Akun email kembali aktif.',
                'hours_ago' => 315,
            ],
        ];

        foreach ($seedRecords as $record) {
            $category = $record['category'] === 'Lainnya (Tidak Ada di Daftar)'
                ? $otherCategory
                : $categories[$record['category']];

            $verifiedCategoryId = $record['verified_category'] !== null
                ? $categories[$record['verified_category']]->id
                : null;

            ItFeedback::query()->create([
                'employee_name' => $record['employee_name'],
                'department_id' => $departments[$record['department']]->id,
                'location_id' => $locations[$record['location']]->id,
                'device_type' => $record['device_type'],
                'problem_category_id' => $category->id,
                'other_problem_desc' => $record['other_problem_desc'],
                'verified_category_id' => $verifiedCategoryId,
                'satisfaction_score' => $record['satisfaction_score'],
                'additional_notes' => $record['additional_notes'],
                'qr_token_id' => $activeToken->id,
                'created_at' => now()->subHours($record['hours_ago']),
            ]);
        }
    }
}
