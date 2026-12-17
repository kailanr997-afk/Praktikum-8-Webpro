@extends('layouts.app')

@section('title', 'Edit Buku - SiPustaka')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Edit Buku</h1>

                <form method="POST" action="{{ route('buku.update', $buku) }}">
                    @csrf
                    @method('PUT')
                    @include('buku::_form')

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
