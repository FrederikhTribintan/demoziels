<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Admin::updateOrCreate(
        ['email' => 'admin@gmail.com'],
        [
            'name' => 'Admin',
            'password' => Hash::make('12345678')
        ]
    );

    User::updateOrCreate(
        ['email' => 'user@gmail.com'],
        [
            'name' => 'User',
            'password' => Hash::make('12345678')
        ]
    );

    \App\Models\Pengajar::updateOrCreate(
        ['email' => 'pengajar@gmail.com'],
        [
            'name' => 'Pengajar',
            'password' => Hash::make('12345678'),
            'bidang_keahlian' => 'Sistem Informasi',
            'sertifikat_kompetensi' => 'sertifikat/dummy.pdf'
        ]
    );
}
}
