@extends('admin.dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Berita</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">Tambah Berita</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 50px">No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Gambar</th>
                <th style="width: 180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $index => $item)
            <tr>
                {{-- Penomoran yang benar untuk pagination --}}
                <td>{{ $index + $posts->firstItem() }}</td>
                <td>{{ $item->title }}</td>
                <td>{{ $item->category->name }}</td>
                <td>
                    @if($item->image)
                        {{-- Folder penyimpanan sesuai controller: news_images --}}
                        <img src="{{ asset('storage/news_images/' . $item->image) }}" width="100" class="img-thumbnail">
                    @else
                        <span class="badge bg-secondary">No Image</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('posts.edit', $item->id) }}" class="btn btn-info btn-sm">Edit</a>
                    
                    <form id="delete-form-{{ $item->id }}" action="{{ route('posts.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $item->id }})">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Navigasi Halaman --}}
    <div class="mt-3">
        {{ $posts->links() }}
    </div>
</div>
@endsection

@section('page-script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data berita ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    {{-- Munculkan SweetAlert jika ada session success --}}
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
    @endif
</script>
@endsection