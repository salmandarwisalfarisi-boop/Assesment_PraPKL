<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $query = Kunjungan::with(['siswa', 'obat']);

        if ($request->filled('q')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama', 'like', "%{$request->q}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $kunjungan = $query->latest('tanggal_kunjungan')->latest('id')->paginate(10)->withQueryString();

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama', 'asc')->get();
        $obat = Obat::orderBy('nama_obat', 'asc')->get();

        return view('kunjungan.create', compact('siswa', 'obat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'keluhan' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'jumlah_obat' => 'required|integer|min:1',
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'obat_id.required' => 'Obat wajib dipilih.',
            'obat_id.exists' => 'Obat tidak ditemukan.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {
            $obat = Obat::where('id', $validated['obat_id'])->lockForUpdate()->firstOrFail();

            if ($validated['jumlah_obat'] > $obat->jumlah_stok) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok tidak cukup, sisa {$obat->jumlah_stok}",
                ]);
            }

            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
            Kunjungan::create($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dicatat.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswa = Siswa::orderBy('nama', 'asc')->get();
        $obat = Obat::orderBy('nama_obat', 'asc')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswa', 'obat'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'keluhan' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'jumlah_obat' => 'required|integer|min:1',
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak ditemukan.',
            'obat_id.required' => 'Obat wajib dipilih.',
            'obat_id.exists' => 'Obat tidak ditemukan.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);

        DB::transaction(function () use ($validated, $kunjungan) {
            $oldObat = Obat::where('id', $kunjungan->obat_id)->lockForUpdate()->firstOrFail();
            $oldObat->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $newObat = ($kunjungan->obat_id == $validated['obat_id'])
                ? $oldObat
                : Obat::where('id', $validated['obat_id'])->lockForUpdate()->firstOrFail();

            if ($validated['jumlah_obat'] > $newObat->jumlah_stok) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok tidak cukup, sisa {$newObat->jumlah_stok}",
                ]);
            }

            $newObat->decrement('jumlah_stok', $validated['jumlah_obat']);
            $kunjungan->update($validated);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::where('id', $kunjungan->obat_id)->lockForUpdate()->first();
            if ($obat) {
                $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }
            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
