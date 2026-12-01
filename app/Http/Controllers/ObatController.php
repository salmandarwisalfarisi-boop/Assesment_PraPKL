<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $query = Obat::query();

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_obat', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $obat = $query->orderBy('nama_obat', 'asc')->paginate(10)->withQueryString();
        $daftarKategori = Obat::select('kategori')->whereNotNull('kategori')->distinct()->orderBy('kategori', 'asc')->pluck('kategori');

        return view('obat.index', compact('obat', 'daftarKategori'));
    }

    public function create(): View
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'nullable|date',
            'gambar' => 'nullable|image|max:2048',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 100 karakter.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'kategori.max' => 'Kategori maksimal 100 karakter.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh bernilai negatif.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'satuan.max' => 'Satuan maksimal 30 karakter.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $destination = public_path('assets/obat');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }

            $file = $request->file('gambar');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $validated['gambar'] = $fileName;
        }

        Obat::create($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat): View
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'kategori' => 'required|string|max:100',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'nullable|date',
            'gambar' => 'nullable|image|max:2048',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 100 karakter.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'kategori.max' => 'Kategori maksimal 100 karakter.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh bernilai negatif.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'satuan.max' => 'Satuan maksimal 30 karakter.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $destination = public_path('assets/obat');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true, true);
            }

            if ($obat->gambar && File::exists($destination . '/' . $obat->gambar)) {
                File::delete($destination . '/' . $obat->gambar);
            }

            $file = $request->file('gambar');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $fileName);
            $validated['gambar'] = $fileName;
        }

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah dipakai pada data kunjungan.');
        }

        if ($obat->gambar) {
            $filePath = public_path('assets/obat/' . $obat->gambar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
