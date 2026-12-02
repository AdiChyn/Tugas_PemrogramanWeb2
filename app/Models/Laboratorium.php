<?php

namespace App\Models;

class Laboratorium
{
    private static $data_lab = [
        [
            'kode_lab'         => 'LAB01',
            'nama_lab'         => 'Lab Pemrograman Dasar & Algoritma',
            'penanggung_jawab' => 'Andi Saputra, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => '40 Unit PC Core i5 RAM 16GB, Proyektor Epson Full HD, AC Sentral, Papan Tulis Kaca, Jaringan Gigabit LAN.'
        ],
        [
            'kode_lab'         => 'LAB02',
            'nama_lab'         => 'Lab Jaringan Komputer & Keamanan Siber',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => '35 Unit PC Linux/Windows Dual Boot, 10 Rak Router & Switch Cisco, Perangkat Crimping & Server Lokal.'
        ],
        [
            'kode_lab'         => 'LAB03',
            'nama_lab'         => 'Lab Basis Data & Rekayasa Perangkat Lunak',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 40,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '40 Unit PC Core i7 RAM 16GB SSD 512GB, Database Server Lokal, Smart TV 65 Inch, Software IDE Lengkap.'
        ],
        [
            'kode_lab'         => 'LAB04',
            'nama_lab'         => 'Lab Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 30,
            'status'           => 'Tersedia',
            'fasilitas'        => '30 Unit Workstation GPU RTX 4060 RAM 32GB, Anaconda & Python Environment, Dual Monitor.'
        ],
        [
            'kode_lab'         => 'LAB05',
            'nama_lab'         => 'Lab Multimedia, Game & Teknologi Imersif',
            'penanggung_jawab' => 'Dian Permata, S.Kom., M.Ds.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => '25 Unit PC Desain Grafis & Rendering, 5 Unit Headset VR Oculus Quest, Drawing Pen Tablet Wacom.'
        ]
    ];

    public static function ambilSemuaLab()
    {
        return self::$data_lab;
    }

    public static function cariKodeLab($kode)
    {
        foreach (self::$data_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$data_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}