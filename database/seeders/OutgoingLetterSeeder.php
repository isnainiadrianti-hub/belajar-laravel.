<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OutgoingLetterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nomor_surat' => '001/FT-KEL/X/2026',
                'tanggal' => '2026-10-04',
                'tujuan' => 'Rektorat',
                'perihal' => 'Laporan Kegiatan',
                'keterangan' => 'Pengiriman laporan kegiatan',
            ],
            [
                'nomor_surat' => '002/FT-KEL/X/2026',
                'tanggal' => '2026-10-05',
                'tujuan' => 'BAA',
                'perihal' => 'Permohonan Data',
                'keterangan' => 'Permohonan data akademik',
            ],
            [
                'nomor_surat' => '003/FT-KEL/X/2026',
                'tanggal' => '2026-10-06',
                'tujuan' => 'LPPM',
                'perihal' => 'Pengajuan Proposal',
                'keterangan' => 'Pengajuan proposal penelitian',
            ],
        ];

        foreach ($data as $surat) {
            DB::table('outgoing_letters')->updateOrInsert(
                ['nomor_surat' => $surat['nomor_surat']],
                $surat + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
