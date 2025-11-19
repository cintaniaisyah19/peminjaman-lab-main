@extends('layouts.staf')

@section('title', 'Validasi Peminjaman')

@section('content')
<div class="content-wrapper">

    <h3 class="mb-4">Validasi Peminjaman</h3>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menunggu as $p)
                    <tr>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->alat->nama_alat }}</td>
                        <td>{{ $p->tanggal_pinjam }}</td>
                        <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                        <td>
                            <a href="{{ route('staf.validasi', $p->id) }}" class="btn btn-success btn-sm">Setujui</a>
                            <a href="{{ route('staf.tolak', $p->id) }}" class="btn btn-danger btn-sm">Tolak</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">Tidak ada permintaan menunggu</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection