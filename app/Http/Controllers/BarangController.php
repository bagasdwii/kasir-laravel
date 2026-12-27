<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\Categori;
use Illuminate\Http\Request;
use App\Exports\TemplateBarangExport;
use App\Imports\BarangImport;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    public function downloadTemplateBarang()
    {
        return Excel::download(new TemplateBarangExport(), 'template_barang.xlsx');
    }

    public function uploadExcelBarang(Request $request)
    {
        $request->validate([
            'excelFile' => 'required|mimes:xls,xlsx',
        ]);

        $user_id = $request->user()->id;
        $file    = $request->file('excelFile');

        Log::info('User ' . $user_id . ' mengupload file Excel: ' . $file->getClientOriginalName());

        try {
            $importer = new BarangImport($user_id);
            Excel::import($importer, $file);

            // Susun pesan ringkasan
            $pesan = "✅ {$importer->berhasil} barang berhasil ditambahkan.";
            if ($importer->dilewati > 0) {
                $pesan .= "\n⚠️ {$importer->dilewati} baris dilewati karena sudah ada:";
                foreach ($importer->pesanLewat as $p) {
                    $pesan .= "\n• $p";
                }
            }

            $sessionKey = $importer->berhasil > 0 ? 'success' : 'info';
            if ($importer->berhasil === 0 && $importer->dilewati === 0) {
                return redirect()->route('barang')->with('error', 'File Excel kosong atau format tidak sesuai template.');
            }

            return redirect()->route('barang')->with($sessionKey, $pesan);

        } catch (\Exception $e) {
            Log::error('Gagal mengimpor barang: ' . $e->getMessage());
            return redirect()->route('barang')->with('error', 'Gagal upload Excel. Pastikan format file sudah sesuai template.');
        }
    }
    public function barang(Request $request)
    {
        // Periksa peran pengguna yang login
        $loggedInUser = Auth::user();
    
        // Ambil semua data Categori tanpa filter user_id
        $dCategori = Categori::all();
    
        // Ambil semua data Barang dan terapkan filter jika ada
        $query = Barang::query();
    
        // Jika ada kategori yang dipilih
        if ($request->has('categori_id') && $request->categori_id != '') {
            $query->where('categori_id', $request->categori_id);
        }
    
        // Jika ada pencarian berdasarkan nama barang
        if ($request->has('search') && $request->search != '') {
            $query->where('namaBarang', 'like', '%' . $request->search . '%');
        }
    
        // Ambil data barang yang telah difilter
        $data = $query->orderBy('created_at', 'desc')->get();
    
        return view('barang', compact('data', 'loggedInUser', 'dCategori'));
    }
    

    public function tambahbarang(Request $request){
        $user_id = $request->user()->id;
        $categori_id = $request->input('categori_id');
    
        // Validasi untuk memastikan tidak ada duplikasi data
        $validator = Validator::make($request->all(), [
            'namaBarang' => [
                'required',
                'string',
                'max:255',
 
                Rule::unique('barangs')
                    ->where('user_id', $user_id)
                    ->where('categori_id', $categori_id)
            ],
            'kodeBarang' => [
                'required',
                'string',
                'max:255',

                Rule::unique('barangs')
                    ->where('user_id', $user_id)
                    ->where('categori_id', $categori_id)
            ],
            // tambahkan aturan validasi lainnya di sini
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Barang gagal ditambahkan. Nama atau kode barang sudah ada di kategori ini.');
        }
    
        // Jika tidak ada data yang sama, buat entri barang
        Barang::create([
            'user_id'     => $user_id,
            'categori_id' => $categori_id,
            'namaBarang'  => trim($request->namaBarang),
            'kodeBarang'  => strtoupper(trim($request->kodeBarang)),
            'hargaBeli'   => $request->hargaBeli,
            'hargaJual'   => $request->hargaJual,
            'stok'        => $request->stok,
        ]);
    
        return redirect()->route('barang')->with('success', 'Barang berhasil ditambahkan.');
    }
    public function tambahcategori(Request $request){
        // Normalisasi nama kategori
        $namaCategori = ucwords(strtolower(trim($request->namaCategori)));

        // Cek duplikat case-insensitive
        $existing = Categori::whereRaw('LOWER(namaCategori) = ?', [strtolower($namaCategori)])
            ->first();

        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Kategori "' . $namaCategori . '" sudah ada.');
        }

        Categori::create([
            'user_id'      => $request->user()->id,
            'namaCategori' => $namaCategori,
        ]);

        return redirect()->route('barang')->with('success', 'Kategori berhasil ditambahkan.');
    }
    
    
    public function tampilbarang($id){
        $data = Barang::find($id);
        $loggedInUser = Auth::user();
        $loggedInOwner = Auth::user()->id; 

        $dCategori =  Categori::all();
        // dd($data);
        return view('/tampilbarang', compact('data', 'loggedInUser', 'dCategori'));
       
    }
    public function updatebarang(Request $request, $id){
        $data = Barang::find($id);
        $data->update($request->all());
        return redirect()->route('barang')->with('success', 'Barang berhasil diperbarui.');
    }
    public function deletebarang($id){
        $data = Barang::find($id);
        if (!$data) {
            return redirect()->route('barang')->with('error', 'Barang tidak ditemukan.');
        }
        $data->delete();
        return redirect()->route('barang')->with('success', 'Barang berhasil dihapus.');
    }
    public function deletecategori($id){
        $categori = Categori::find($id);
        if (!$categori) {
            return redirect()->route('barang')->with('error', 'Kategori tidak ditemukan.');
        }
        // Cek apakah masih ada barang yang memakai kategori ini
        $jumlahBarang = Barang::where('categori_id', $id)->count();
        if ($jumlahBarang > 0) {
            return redirect()->route('barang')->with(
                'error',
                "Kategori \"{$categori->namaCategori}\" tidak bisa dihapus karena masih ada $jumlahBarang barang yang terikat. Hapus atau pindahkan barang tersebut terlebih dahulu."
            );
        }

        $categori->delete();
        return redirect()->route('barang')->with('success', "Kategori \"{$categori->namaCategori}\" berhasil dihapus.");
    }
    
}
