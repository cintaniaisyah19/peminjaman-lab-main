<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use App\Models\Alat; 
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // ==============================
    // INDEX
    // ==============================
    public function index()
    {
        return view('admin.peminjaman.index', [
            'peminjaman' => Peminjaman::with(['user','alat','laboratorium'])->get()
        ]);
    }

    // ==============================
    // CREATE
    // ==============================
    public function create()
    {
        $laboratorium = Laboratorium::all();
        $alat = Alat::all();

        return view('admin.peminjaman.create', compact('laboratorium', 'alat'));
    }

    // ==============================
    // STORE
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'lab_id'      => 'required|exists:laboratorium,id',
            'alat_id'     => 'required|exists:alat,id',
            'tgl_pinjam'  => 'required|date',
            'kembali'     => 'required|date|after:tgl_pinjam',
        ]);

        $peminjaman = new Peminjaman();
        $peminjaman->lab_id           = $request->lab_id;
        $peminjaman->alat_id          = $request->alat_id;
        $peminjaman->user_id          = auth()->user()->id;
        $peminjaman->tanggal_pinjam   = $request->tgl_pinjam;
        $peminjaman->tanggal_kembali  = $request->kembali;
        $peminjaman->keterangan       = $request->keterangan ?? '-';
        $peminjaman->status           = "pending";
        $peminjaman->status_pengembalian = "belum dikembalikan";
        $peminjaman->save();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman Berhasil Ditambahkan');
    }

    // ==============================
    // EDIT
    // ==============================
    public function edit($id)
    {
        return view('admin.peminjaman.edit', [
            'peminjaman'   => Peminjaman::findOrFail($id),
            'laboratorium' => Laboratorium::all(),
            'alat'         => Alat::all()
        ]);
    }

    // ==============================
    // UPDATE
    // ==============================
    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Validasi sesuai input form edit
        $request->validate([
            'status'               => 'required',
            'status_pengembalian'  => 'required',
        ]);

        // Update
        $peminjaman->status               = $request->status;
        $peminjaman->status_pengembalian  = $request->status_pengembalian;
        $peminjaman->save();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil diubah!');
    }

    // ==============================
    // DELETE
    // ==============================
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil dihapus!');
    }

// ==============================
// VALIDASI (untuk staf)
// ==============================
public function validasi()
{
    $peminjaman = Peminjaman::with(['user', 'alat', 'laboratorium'])
                    ->where('status', 'pending')
                    ->get();

    return view('staf.peminjaman', compact('peminjaman'));
}

// ==============================
// APPROVE PEMINJAMAN
// ==============================
public function approve($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $peminjaman->status = 'disetujui';
    $peminjaman->save();

    return back()->with('success', 'Peminjaman berhasil disetujui');
}

// ==============================
// REJECT PEMINJAMAN
// ==============================
public function reject($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $peminjaman->status = 'ditolak';
    $peminjaman->save();

    return back()->with('success', 'Peminjaman berhasil ditolak');
}

// ==============================
// PENGEMBALIAN (untuk staf)
// ==============================
public function pengembalian()
{
    $peminjaman = Peminjaman::with(['user', 'alat', 'laboratorium'])
                    ->where('status', 'disetujui')
                    ->where('status_pengembalian', 'belum dikembalikan')
                    ->get();

    return view('staf.pengembalian', compact('peminjaman'));
}

// ==============================
// KONFIRMASI PENGEMBALIAN
// ==============================
public function konfirmasiPengembalian($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $peminjaman->status_pengembalian = 'sudah dikembalikan';
    $peminjaman->save();

    return back()->with('success', 'Pengembalian berhasil dikonfirmasi');
}
}