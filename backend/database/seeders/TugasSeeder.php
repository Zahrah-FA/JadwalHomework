<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MataKuliah;
use App\Models\Tugas;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class TugasSeeder extends Seeder{

public function run()
{
    $user = User::first();
    if (!$user) {
        $this->command->error('Pastikan Anda sudah memiliki minimal 1 User di database.');
        return;
    }

    $jsonPath = base_path('homework_schedule_updated_fixed.json');
    if (!File::exists($jsonPath)) {
        $this->command->error("File JSON tidak ditemukan di: " . $jsonPath);
        return;
    }

    $data = json_decode(File::get($jsonPath), true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $this->command->error("Kesalahan parsing JSON: " . json_last_error_msg());
        return;
    }

    $this->command->info('Memulai seeding data Tugas dari JSON...');

    $processedCount = 0;

    foreach ($data as $rowData) {
        // Ambil nama mata kuliah dari JSON
        $subjectName = trim($rowData['mata_pelajaran']);

        // Cari ID mata kuliah berdasarkan nama
        $mataKuliah = MataKuliah::where('nama', $subjectName)->first();

        if (!$mataKuliah) {
            $this->command->warn("Melewatkan Tugas: {$rowData['nama_tugas']} karena mata kuliah '{$subjectName}' tidak ditemukan.");
            continue;
        }

        // Tangani tanggal dengan aman
        try {
            $deadline = Carbon::parse($rowData['deadline']);
            $createdAt = isset($rowData['tanggal_dibuat'])
                ? Carbon::parse($rowData['tanggal_dibuat'])
                : Carbon::now();
        } catch (\Exception $e) {
            $this->command->warn("Melewatkan Tugas: {$rowData['nama_tugas']} karena format tanggal tidak valid.");
            continue;
        }

        // Simpan tugas ke database
        Tugas::create([
        'user_id' => $user->id,
        'mata_kuliah_id' => $mataKuliah->id,
        'subject_name' => $subjectName,
        'judul' => trim($rowData['nama_tugas']),
        'deskripsi' => 'ID: ' . $rowData['id_homework'] . '.',
        'deadline' => $deadline,
        'is_completed' => (trim($rowData['status']) === 'Selesai'),
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
        ]);
        $processedCount++;
    }

    $this->command->info("Seeding selesai — total {$processedCount} tugas berhasil dimasukkan.");
}
}