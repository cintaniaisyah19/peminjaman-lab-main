<?php

namespace App\Http\Controllers;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use App\Models\Alat;  // ← WAJIB DITAMBAH
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data_lab = Laboratorium::paginate(3);
        $data_peminjaman = Peminjaman::with('user')->paginate(3);

        $user = auth()->user();
        $fields = ['program_studi', 'angkatan', 'alamat'];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($user->$field)) {
                $filled++;
            }
        }

        $completion = round(($filled / count($fields)) * 100);

        $user->is_profile_complete = ($completion == 100);
        $user->save();

        return view('admin.dashboard', [
            'data_lab' => $data_lab,
            'data_peminjaman' => $data_peminjaman,
            'user' => $user,
            'completion' => $completion,
        ]);
    }

    public function stafDashboard()
    {
        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();

        // kondisi harus persis seperti ENUM di database
        $rusak = Alat::whereIn('kondisi', ['Rusak', 'Perbaikan'])->count();

        return view('staf.dashboard', compact('menunggu', 'dipinjam', 'rusak'));
    }
}