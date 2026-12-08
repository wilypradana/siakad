<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MapelController extends Controller
{
    public function index()
    {
        $data_mapel = Mapel::all();
        return view('admin.mapel.index', compact('data_mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel'    => 'required|string|max:50',
            'nama_mapel'    => 'required|string|max:255',
            'kelompok'      => 'required|string|max:50',
            'jurusan_mapel' => 'nullable|string|max:50',
            'kkm'           => 'nullable|integer|min:0|max:100',
        ]);

        $mapel = new Mapel();
        $mapel->fill($request->except(['_token', '_method', 'kkm']));

        if (Schema::hasColumn('mapels', 'kkm')) {
            $mapel->kkm = $request->filled('kkm') ? (int) $request->kkm : 75;
        }

        $mapel->save();

        return back()->with('success', 'Mata Pelajaran berhasil ditambah!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mapel'    => 'required|string|max:50',
            'nama_mapel'    => 'required|string|max:255',
            'kelompok'      => 'required|string|max:50',
            'jurusan_mapel' => 'nullable|string|max:50',
            'kkm'           => 'nullable|integer|min:0|max:100',
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->fill($request->except(['_token', '_method', 'kkm']));

        if (Schema::hasColumn('mapels', 'kkm')) {
            $mapel->kkm = $request->filled('kkm') ? (int) $request->kkm : ($mapel->kkm ?? 75);
        }

        $mapel->save();

        return back()->with('success', 'Mapel berhasil diupdate!');
    }

    public function updateKkmMassal(Request $request)
    {
        $request->validate([
            'kkm'      => 'required|integer|min:0|max:100',
            'kelompok' => 'nullable|string',
        ]);

        if (!Schema::hasColumn('mapels', 'kkm')) {
            return back()->with('error', 'Kolom kkm belum tersedia pada tabel mapels di database.');
        }

        $query = Mapel::query();
        if ($request->filled('kelompok') && $request->kelompok !== 'SEMUA') {
            $query->whereRaw('LOWER(kelompok) = ?', [strtolower($request->kelompok)]);
        }

        $jumlah = $query->update(['kkm' => (int) $request->kkm]);

        return back()->with('success', "KKM untuk {$jumlah} mata pelajaran berhasil diseragamkan menjadi {$request->kkm}!");
    }

    public function destroy($id)
    {
        Mapel::findOrFail($id)->delete();
        return back()->with('success', 'Mapel berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,txt|max:2048']);

        $hasColKkm = Schema::hasColumn('mapels', 'kkm');

        if ($request->hasFile('file')) {
            $fileData = fopen($request->file('file')->getPathname(), 'r');
            fgetcsv($fileData); // Lewati baris pertama (Judul/Header)

            while (($row = fgetcsv($fileData, 1000, ",")) !== false) {
                if (count($row) == 1 && strpos($row[0], ';') !== false) {
                    $row = explode(';', $row[0]);
                }

                if (isset($row[0]) && trim($row[0]) != '') {
                    $nama_mapel = trim($row[0]);

                    $clean_name    = preg_replace('/[^A-Za-z]/', '', $nama_mapel);
                    $kode_otomatis = strtoupper(substr($clean_name, 0, 3)) . '-' . rand(100, 999);

                    $kkmImport = 75;
                    if (isset($row[1]) && is_numeric(trim($row[1]))) {
                        $angka = (int) trim($row[1]);
                        if ($angka >= 0 && $angka <= 100) {
                            $kkmImport = $angka;
                        }
                    }

                    $defaults = [
                        'kode_mapel' => $kode_otomatis,
                        'kelompok'   => 'Umum',
                    ];

                    if ($hasColKkm) {
                        $defaults['kkm'] = $kkmImport;
                    }

                    Mapel::firstOrCreate(
                        ['nama_mapel' => $nama_mapel],
                        $defaults
                    );
                }
            }

            fclose($fileData);
        }

        return back()->with('success', 'Data Mata Pelajaran berhasil diimport massal!');
    }
}