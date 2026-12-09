<?php

namespace Database\Seeders;

use App\Models\Pejabat;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti nama/jabatan sesuai 6 pejabat sebenarnya (Karo & Inspektur).
        $daftar = [
            ['Karo 1', 'Kepala Biro 1'],
            ['Karo 2', 'Kepala Biro 2'],
            ['Karo 3', 'Kepala Biro 3'],
            ['Inspektur 1', 'Inspektur I'],
            ['Inspektur 2', 'Inspektur II'],
            ['Inspektur 3', 'Inspektur III'],
        ];

        foreach ($daftar as $i => [$nama, $jabatan]) {
            Pejabat::create(['nama' => $nama, 'jabatan' => $jabatan, 'urutan' => $i + 1]);
        }

        // Ganti email & password sebelum dipakai sungguhan.
        User::create(['name' => 'Mahesa', 'email' => 'mahesa@example.com', 'password' => 'ganti-password', 'role' => 'admin']);
        User::create(['name' => 'Riri', 'email' => 'riri@example.com', 'password' => 'ganti-password', 'role' => 'admin']);
        User::create(['name' => 'Pak Ses', 'email' => 'ses@example.com', 'password' => 'ganti-password', 'role' => 'pimpinan']);
        User::create([
            'name' => 'Sekretaris Karo 1', 'email' => 'sekretaris1@example.com', 'password' => 'ganti-password',
            'role' => 'sekretaris', 'pejabat_id' => Pejabat::where('nama', 'Karo 1')->value('id'),
        ]);
    }
}
