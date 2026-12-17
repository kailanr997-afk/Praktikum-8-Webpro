<?php

namespace Modules\Peminjaman\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Peminjaman\Http\Requests\PeminjamanRequest;
use Modules\Peminjaman\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('peminjaman::index');
    }

    public function data()
    {
        $items = Peminjaman::latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'nama_peminjam' => $item->nama_peminjam,
                'judul_buku' => $item->judul_buku,
                'tanggal_pinjam' => $item->tanggal_pinjam,
                'tanggal_kembali' => $item->tanggal_kembali,
                'status' => $item->status,
                'bukti_file' => $item->bukti_file,
                'bukti_url' => $item->bukti_file ? Storage::url($item->bukti_file) : null,
            ];
        });

        return response()->json(['data' => $items]);
    }

    public function store(PeminjamanRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('bukti_file')) {
            $data['bukti_file'] = $request->file('bukti_file')->store('bukti_peminjaman', 'public');
        }

        $peminjaman = Peminjaman::create($data);

        return response()->json([
            'message' => 'Data peminjaman berhasil ditambahkan.',
            'data' => $peminjaman,
        ], 201);
    }

    public function show(Peminjaman $peminjaman)
    {
        return response()->json([
            'data' => $peminjaman,
            'bukti_url' => $peminjaman->bukti_file ? Storage::url($peminjaman->bukti_file) : null,
        ]);
    }

    public function update(PeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $data = $request->validated();

        if ($request->hasFile('bukti_file')) {
            // Hapus file lama jika ada
            if ($peminjaman->bukti_file && Storage::disk('public')->exists($peminjaman->bukti_file)) {
                Storage::disk('public')->delete($peminjaman->bukti_file);
            }
            $data['bukti_file'] = $request->file('bukti_file')->store('bukti_peminjaman', 'public');
        }

        $peminjaman->update($data);

        return response()->json([
            'message' => 'Data peminjaman berhasil diperbarui.',
            'data' => $peminjaman,
        ]);
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->bukti_file && Storage::disk('public')->exists($peminjaman->bukti_file)) {
            Storage::disk('public')->delete($peminjaman->bukti_file);
        }

        $peminjaman->delete();

        return response()->json([
            'message' => 'Data peminjaman dan berkas bukti berhasil dihapus.',
        ]);
    }
}