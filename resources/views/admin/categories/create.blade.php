@extends('admin.dashboard') {{-- Mengambil bingkai dashboard --}}

@section('content') {{-- Mulai memasukkan konten ke dalam @yield('content') di dashboard --}}

<div class="container-fluid p-4">
    <div class="card"> {{-- Tambahkan class 'card' supaya tampilannya kotak rapi khas AdminLTE --}}
        <div class="card-header">
            <h3 class="card-title">Tambah Kategori Baru</h3>
        </div>
        
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" 
                           placeholder="Masukkan nama kategori...">
                    
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection {{-- Selesai --}}