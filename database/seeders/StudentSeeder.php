<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'nim' => '001',
                'name' => 'Ahmad Aziz Wira Widodo',
                'email' => 'wira.aziz@gmail.com',
                'address' => 'Surabaya',
                'phone' => '081234567890',
            ],
            [
                'nim' => '002',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'address' => 'Bandung',
                'phone' => '082345678901',
            ],
            [
                'nim' => '003',
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@gmail.com',
                'address' => 'Surabaya',
                'phone' => '083456789012',
            ],
            [
                'nim' => '004',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@gmail.com',
                'address' => 'Jakarta',
                'phone' => '084567890123',
            ],
            [
                'nim' => '005',
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'address' => 'Yogyakarta',
                'phone' => '085678901234',
            ],
            [
                'nim' => '006',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@gmail.com',
                'address' => 'Semarang',
                'phone' => '086789012345',
            ],
            [
                'nim' => '007',
                'name' => 'Intan Permata Sari',
                'email' => 'intan.permata@gmail.com',
                'address' => 'Malang',
                'phone' => '087890123456',
            ],
            [
                'nim' => '008',
                'name' => 'Yoga Saputra',
                'email' => 'yoga.saputra@gmail.com',
                'address' => 'Denpasar',
                'phone' => '088901234567',
            ],
            [
                'nim' => '009',
                'name' => 'Nadia Putri Ramadhani',
                'email' => 'nadia.putri@gmail.com',
                'address' => 'Makassar',
                'phone' => '089012345678',
            ],
            [
                'nim' => '010',
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@gmail.com',
                'address' => 'Medan',
                'phone' => '081122334455',
            ],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}