<?php

namespace Database\Seeders;

use App\Models\Example;
use Illuminate\Database\Seeder;

class ExampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
    [
        'kode' => 'BRG-001',
        'nama' => 'Laptop ASUS',
        'jumlah' => 10,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-01-15',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-002',
        'nama' => 'Monitor LG 24"',
        'jumlah' => 25,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-01-20',
        'tanggal_keluar' => '2024-02-01',
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-003',
        'nama' => 'Keyboard Mechanical',
        'jumlah' => 50,
        'satuan' => 'Pcs',
        'tanggal_masuk' => '2024-02-01',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-004',
        'nama' => 'Mouse Wireless',
        'jumlah' => 0,
        'satuan' => 'Pcs',
        'tanggal_masuk' => '2024-02-10',
        'tanggal_keluar' => '2024-03-01',
        'status' => 'tidak tersedia',
    ],
    [
        'kode' => 'BRG-005',
        'nama' => 'Printer Epson L3210',
        'jumlah' => 5,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-03-01',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-006',
        'nama' => 'Webcam HD',
        'jumlah' => 12,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-03-05',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-007',
        'nama' => 'Speaker Bluetooth',
        'jumlah' => 8,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-03-10',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-008',
        'nama' => 'External Hard Drive 1TB',
        'jumlah' => 15,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-03-12',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-009',
        'nama' => 'USB-C Hub',
        'jumlah' => 20,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-03-15',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-010',
        'nama' => 'Smartphone Android',
        'jumlah' => 30,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-01',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-011',
        'nama' => 'Tablet iPad',
        'jumlah' => 7,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-05',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-012',
        'nama' => 'Headset Gaming',
        'jumlah' => 9,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-10',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-013',
        'nama' => 'Router Wi-Fi',
        'jumlah' => 4,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-12',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-014',
        'nama' => 'Projector HD',
        'jumlah' => 2,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-15',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
    [
        'kode' => 'BRG-015',
        'nama' => 'Desk Lamp LED',
        'jumlah' => 18,
        'satuan' => 'Unit',
        'tanggal_masuk' => '2024-04-20',
        'tanggal_keluar' => null,
        'status' => 'tersedia',
    ],
];

        foreach ($data as $item) {
            Example::firstOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
