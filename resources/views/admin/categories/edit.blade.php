@extends('admin.dashboard') {{-- Tarik bingkai AdminLTE --}}

@section('content') {{-- Masukkan konten ke dalam @yield('content') --}}

<div class="container-fluid p-4">
    <div class="card"> {{-- Pakai card supaya tampilannya konsisten (kotak putih) --}}
        <div class="card-header">
            <h3 class="card-title">Edit Kategori</h3>
        </div>
        
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Wajib ada untuk proses Update --}}
                
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $category->name) }}">
                    
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Update
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection {{-- Tutup section --}}