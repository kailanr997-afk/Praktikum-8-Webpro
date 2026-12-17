@extends('layouts.app')

@section('title', 'Daftar Buku - SiPustaka')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Daftar Buku</h1>
        <p class="text-muted mb-0">Kelola dan cari koleksi buku perpustakaan.</p>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah Buku</a>
    @endif
</div>

<form method="GET" action="{{ route('buku.index') }}" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-6">
        <label for="search" class="visually-hidden">Cari buku</label>
        <input
            type="search"
            class="form-control"
            id="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari judul, penulis, atau penerbit"
        >
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if($search)
            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Judul</th>
                    <th scope="col">Penulis</th>
                    <th scope="col">Penerbit</th>
                    <th scope="col">Tahun</th>
                    <th scope="col">Stok</th>
                    @if(auth()->user()->role === 'admin')
                        <th scope="col">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $loop->index }}</td>
                        <td>{{ $buku->judul }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>
                        <td>{{ $buku->stok }}</td>
                        @if(auth()->user()->role === 'admin')
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('buku.destroy', $buku) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="text-center text-muted py-4">
                            {{ $search ? 'Buku tidak ditemukan.' : 'Belum ada data buku.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $bukus->links() }}
</div>
@endsection
