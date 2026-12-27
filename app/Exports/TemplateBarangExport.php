<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TemplateBarangExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function array(): array
    {
        // Baris contoh agar user tahu format yang benar
        return [
            ['Makanan', 'Mie Goreng', 'MG-001', 3000, 5000],
            ['Minuman', 'Teh Botol', 'TB-001', 4000, 6000],
        ];
    }

    public function headings(): array
    {
        return ['kategori', 'nama_barang', 'kode_barang', 'harga_beli', 'harga_jual'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 25,
            'C' => 15,
            'D' => 15,
            'E' => 15,
        ];
    }
}
