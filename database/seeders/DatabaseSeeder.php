<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Facility;
use App\Models\Location;
use App\Models\Report;
use App\Models\ProgressLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Sarpras',
            'email' => 'admin@pantausarpras.ac.id',
            'password' => Hash::make('admin123'),
        ]);

        $f1 = Facility::create(['nama_kategori' => 'AC & Pendingin', 'icon' => 'bi-snow', 'deskripsi' => 'Pendingin ruangan, kipas angin, exhaust']);
        $f2 = Facility::create(['nama_kategori' => 'Proyektor & Multimedia', 'icon' => 'bi-projector', 'deskripsi' => 'LCD Proyektor, layar, kabel HDMI, audio']);
        $f3 = Facility::create(['nama_kategori' => 'Kelistrikan & Lampu', 'icon' => 'bi-lightning-charge', 'deskripsi' => 'Stopkontak, saklar, lampu ruangan']);
        $f4 = Facility::create(['nama_kategori' => 'Sarana Kelas & Meja', 'icon' => 'bi-building', 'deskripsi' => 'Kursi kuliah, meja dosen, papan tulis, pintu']);

        $l1 = Location::create(['nama_gedung' => 'Gedung J (FKI)', 'lantai' => 'Lantai 2', 'ruangan' => 'Ruang J.204']);
        $l2 = Location::create(['nama_gedung' => 'Gedung J (FKI)', 'lantai' => 'Lantai 3', 'ruangan' => 'Lab Rekayasa Perangkat Lunak']);
        $l3 = Location::create(['nama_gedung' => 'Gedung Induk Siti Walidah', 'lantai' => 'Lantai 4', 'ruangan' => 'Ruang Seminar']);

        $r1 = Report::create([
            'kode_laporan' => 'LP-202612-001',
            'facility_id' => $f1->id,
            'location_id' => $l1->id,
            'nama_pelapor' => 'Rama Ady Zhafransyah',
            'identitas_pelapor' => 'L200250060',
            'judul_laporan' => 'AC Ruang J.204 Tidak Dingin & Meneteskan Air',
            'detail_kerusakan' => 'Unit AC bagian depan mengeluarkan angin panas dan air menetes ke dekat meja mahasiswa.',
            'status' => 'on_progress',
        ]);

        ProgressLog::create([
            'report_id' => $r1->id,
            'user_id' => $admin->id,
            'status_baru' => 'on_progress',
            'catatan' => 'Teknisi sudah mengecek lokasi, sedang dilakukan pembersihan saluran pembuangan dan pengisian freon.',
        ]);

        Report::create([
            'kode_laporan' => 'LP-202612-002',
            'facility_id' => $f2->id,
            'location_id' => $l2->id,
            'nama_pelapor' => 'Aulia Rahman',
            'identitas_pelapor' => 'L200250088',
            'judul_laporan' => 'Kabel HDMI Proyektor Lab RPL Putus-putus',
            'detail_kerusakan' => 'Tampilan layar sering berkedip ungu saat disambungkan ke laptop dosen.',
            'status' => 'pending',
        ]);
    }
}