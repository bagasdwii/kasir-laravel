<?php

namespace App\Imports;

use App\Models\Barang;
use App\Models\Categori;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class BarangImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    protected $user_id;

    public int $berhasil  = 0;
    public int $dilewati  = 0;
    public array $pesanLewat = [];

    public function __construct($user_id)
    {
        $this->user_id = $user_id;
    }

    public function model(array $row)
    {
        // Abaikan baris kosong
        if (empty($row['nama_barang']) || empty($row['kode_barang']) || empty($row['kategori'])) {
            return null;
        }

        // Normalisasi
        $namaKategori = ucwords(strtolower(trim($row['kategori'])));
        $namaBarang   = trim($row['nama_barang']);
        $kodeBarang   = strtoupper(trim($row['kode_barang']));
        $hargaBeli    = (int) $row['harga_beli'];
        $hargaJual    = (int) $row['harga_jual'];

        // Cari atau buat kategori (case-insensitive)
        $categori = Categori::whereRaw('LOWER(namaCategori) = ?', [strtolower($namaKategori)])->first();
        if (!$categori) {
            $categori = Categori::create([
                'namaCategori' => $namaKategori,
                'user_id'      => $this->user_id,
            ]);
        }

        // Cek duplikat kode barang
        $existingByKode = Barang::whereRaw('LOWER(kodeBarang) = ?', [strtolower($kodeBarang)])->first();
        if ($existingByKode) {
            $this->dilewati++;
            $this->pesanLewat[] = "\"$namaBarang\" (kode $kodeBarang) — kode sudah dipakai barang lain.";
            return null;
        }

        // Cek duplikat nama di kategori yang sama
        $existingByNama = Barang::whereRaw('LOWER(namaBarang) = ?', [strtolower($namaBarang)])
            ->where('categori_id', $categori->id)->first();
        if ($existingByNama) {
            $this->dilewati++;
            $this->pesanLewat[] = "\"$namaBarang\" — nama sudah ada di kategori $namaKategori.";
            return null;
        }

        $this->berhasil++;

        return new Barang([
            'user_id'     => $this->user_id,
            'namaBarang'  => $namaBarang,
            'categori_id' => $categori->id,
            'kodeBarang'  => $kodeBarang,
            'hargaBeli'   => $hargaBeli,
            'hargaJual'   => $hargaJual,
            'stok'        => 0,
        ]);
    }
}
