<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Seeder 5 siswa per kelas (total 60 siswa untuk Kelas 1 A s/d Kelas 6 B).
     * Di Kelas 5 A terdapat Aksa dan Teknik siswa.
     */
    public function run(): void
    {
        $studentsByClass = [
            'Kelas 1 A' => [
                ['name' => 'Budi galaksi', 'email' => 'siswa@example.com'],
                ['name' => 'Adi Pratama', 'email' => 'adipratama@example.com'],
                ['name' => 'Siti Nurhaliza', 'email' => 'sitinurhaliza@example.com'],
                ['name' => 'Raka Maulana', 'email' => 'rakamaulana@example.com'],
                ['name' => 'Dewi Lestari', 'email' => 'dewilestari@example.com'],
            ],
            'Kelas 1 B' => [
                ['name' => 'Bagas Saputra', 'email' => 'bagassaputra@example.com'],
                ['name' => 'Putri Rahayu', 'email' => 'putrirahayu@example.com'],
                ['name' => 'Dimas Nugroho', 'email' => 'dimasnugroho@example.com'],
                ['name' => 'Intan Permata', 'email' => 'intanpermata@example.com'],
                ['name' => 'Fajar Setiawan', 'email' => 'fajarsetiawan@example.com'],
            ],
            'Kelas 2 A' => [
                ['name' => 'Bayu Kusuma', 'email' => 'bayukusuma@example.com'],
                ['name' => 'Nadia Safitri', 'email' => 'nadiasafitri@example.com'],
                ['name' => 'Rizky Ramadhan', 'email' => 'rizkyramadhan@example.com'],
                ['name' => 'Ayu Wulandari', 'email' => 'ayuwulandari@example.com'],
                ['name' => 'Galih Prakoso', 'email' => 'galihprakoso@example.com'],
            ],
            'Kelas 2 B' => [
                ['name' => 'Arif Hidayat', 'email' => 'arifhidayat@example.com'],
                ['name' => 'Ratna Sari', 'email' => 'ratnasari@example.com'],
                ['name' => 'Ilham Fauzi', 'email' => 'ilhamfauzi@example.com'],
                ['name' => 'Maya Puspita', 'email' => 'mayapuspita@example.com'],
                ['name' => 'Tegar Wibowo', 'email' => 'tegarwibowo@example.com'],
            ],
            'Kelas 3 A' => [
                ['name' => 'Danang Kurniawan', 'email' => 'danangkurniawan@example.com'],
                ['name' => 'Fitriani', 'email' => 'fitriani@example.com'],
                ['name' => 'Hendra Wijaya', 'email' => 'hendrawijaya@example.com'],
                ['name' => 'Larasati', 'email' => 'larasati@example.com'],
                ['name' => 'Yoga Pratama', 'email' => 'yogapratama@example.com'],
            ],
            'Kelas 3 B' => [
                ['name' => 'Eko Prasetyo', 'email' => 'ekoprasetyo@example.com'],
                ['name' => 'Siska Amelia', 'email' => 'siskaamelia@example.com'],
                ['name' => 'Wahyu Pamungkas', 'email' => 'wahyupamungkas@example.com'],
                ['name' => 'Rina Marlina', 'email' => 'rinamarlina@example.com'],
                ['name' => 'Bima Sakti', 'email' => 'bimasakti@example.com'],
            ],
            'Kelas 4 A' => [
                ['name' => 'Rendi Gunawan', 'email' => 'rendigunawan@example.com'],
                ['name' => 'Nisa Aulia', 'email' => 'nisaaulia@example.com'],
                ['name' => 'Panji Asmoro', 'email' => 'panjiasmoro@example.com'],
                ['name' => 'Sekar Arum', 'email' => 'sekararum@example.com'],
                ['name' => 'Zaki Mubarok', 'email' => 'zakimubarok@example.com'],
            ],
            'Kelas 4 B' => [
                ['name' => 'Alif Firmansyah', 'email' => 'aliffirmansyah@example.com'],
                ['name' => 'Citra Kirana', 'email' => 'citrakirana@example.com'],
                ['name' => 'Dika Permana', 'email' => 'dikapermana@example.com'],
                ['name' => 'Melati Anggraini', 'email' => 'melatianggraini@example.com'],
                ['name' => 'Reza Pahlevi', 'email' => 'rezapahlevi@example.com'],
            ],
            'Kelas 5 A' => [
                ['name' => 'Aksa', 'email' => 'aksa@example.com'],
                ['name' => 'Teknik siswa', 'email' => 'tekniksiswa@example.com'],
                ['name' => 'Naufal Hakim', 'email' => 'naufalhakim@example.com'],
                ['name' => 'Tiara Kusuma', 'email' => 'tiarakusuma@example.com'],
                ['name' => 'Satria Utama', 'email' => 'satriautama@example.com'],
            ],
            'Kelas 5 B' => [
                ['name' => 'Farhan Maulana', 'email' => 'farhanmaulana@example.com'],
                ['name' => 'Gita Savitri', 'email' => 'gitasavitri@example.com'],
                ['name' => 'Kevin Adriansyah', 'email' => 'kevinadriansyah@example.com'],
                ['name' => 'Laila Maghfiroh', 'email' => 'lailamaghfiroh@example.com'],
                ['name' => 'Vino Bastian', 'email' => 'vinobastian@example.com'],
            ],
            'Kelas 6 A' => [
                ['name' => 'Aditya Putra', 'email' => 'adityaputra@example.com'],
                ['name' => 'Bella Shofie', 'email' => 'bellashofie@example.com'],
                ['name' => 'Candra Wijaya', 'email' => 'candrawijaya@example.com'],
                ['name' => 'Dina Lorenza', 'email' => 'dinalorenza@example.com'],
                ['name' => 'Erlangga', 'email' => 'erlangga@example.com'],
            ],
            'Kelas 6 B' => [
                ['name' => 'Fikri Haikal', 'email' => 'fikrihaikal@example.com'],
                ['name' => 'Hana Pertiwi', 'email' => 'hanapertiwi@example.com'],
                ['name' => 'Irwan Syahputra', 'email' => 'irwansyahputra@example.com'],
                ['name' => 'Kartika Sari', 'email' => 'kartikasari@example.com'],
                ['name' => 'Lukman Hakim', 'email' => 'lukmanhakim@example.com'],
            ],
        ];

        foreach ($studentsByClass as $className => $students) {
            $class = Classes::where('name', $className)->first();
            if (!$class) {
                continue;
            }

            foreach ($students as $studentData) {
                $student = User::updateOrCreate(
                    ['email' => $studentData['email']],
                    [
                        'name'     => $studentData['name'],
                        'role'     => 'siswa',
                        'status'   => 'aktif',
                        'password' => Hash::make('password'),
                    ]
                );

                // Masukkan siswa ke kelas tanpa menghapus relasi yang sudah ada
                $class->students()->syncWithoutDetaching([$student->id]);
            }
        }
    }
}

