<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classes;
use Illuminate\Support\Facades\Hash;

class AdditionalGuruSeeder extends Seeder
{
    /**
     * Seeder 12 guru (1 guru per kelas dari Kelas 1 A s/d Kelas 6 B).
     * Kelas 5 A diampu oleh Bu Margareta.
     */
    public function run(): void
    {
        // Format email: nama tanpa spasi huruf kecil @example.com
        $guruKelas = [
            [
                'name'       => 'Budianto',
                'email'      => 'budianto@example.com',
                'class_name' => 'Kelas 1 A',
            ],
            [
                'name'       => 'Wahyudi',
                'email'      => 'wahyudi@example.com',
                'class_name' => 'Kelas 1 B',
            ],
            [
                'name'       => 'Slamet Riyadi',
                'email'      => 'slametriyadi@example.com',
                'class_name' => 'Kelas 2 A',
            ],
            [
                'name'       => 'Supriyanto',
                'email'      => 'supriyanto@example.com',
                'class_name' => 'Kelas 2 B',
            ],
            [
                'name'       => 'Bambang Sutrisno',
                'email'      => 'bambangsutrisno@example.com',
                'class_name' => 'Kelas 3 A',
            ],
            [
                'name'       => 'Triyono',
                'email'      => 'triyono@example.com',
                'class_name' => 'Kelas 3 B',
            ],
            [
                'name'       => 'Heru Santoso',
                'email'      => 'herusantoso@example.com',
                'class_name' => 'Kelas 4 A',
            ],
            [
                'name'       => 'Agus Widodo',
                'email'      => 'aguswidodo@example.com',
                'class_name' => 'Kelas 4 B',
            ],
            [
                'name'       => 'Margareta',
                'email'      => 'margareta@example.com',
                'class_name' => 'Kelas 5 A',
            ],
            [
                'name'       => 'Darmanto',
                'email'      => 'darmanto@example.com',
                'class_name' => 'Kelas 5 B',
            ],
            [
                'name'       => 'Widyastuti',
                'email'      => 'widyastuti@example.com',
                'class_name' => 'Kelas 6 A',
            ],
            [
                'name'       => 'Sulistyowati',
                'email'      => 'sulistyowati@example.com',
                'class_name' => 'Kelas 6 B',
            ],
        ];

        foreach ($guruKelas as $data) {
            $guru = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'role'     => 'guru',
                    'status'   => 'aktif',
                    'password' => Hash::make('password'),
                ]
            );

            Classes::where('name', $data['class_name'])
                ->update(['teacher_id' => $guru->id]);
        }
    }
}
