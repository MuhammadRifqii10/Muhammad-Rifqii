@extends('admin.dashboard')

@section('content')
<style>
    /* CSS supaya editor Summernote rapi dan gambar tidak meluber */
    .note-editable {
        background-color: #fff !important;
        min-height: 400px !important;
    }
    .note-editable img {
        max-width: 100% !important; /* Gambar otomatis ikut lebar editor */
        height: auto !important;
    }
    .note-editor.note-frame {
        border: 1px solid #dee2e6 !important;
    }
</style>

<div class="container">
    <div class="card border-0 shadow-sm rounded">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">Tambah Berita Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label class="fw-bold">Judul Berita</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" placeholder="Masukkan Judul">
                    @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold">Kategori</label>
                    <select class="form-control @error('category_id') is-invalid @enderror" name="category_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="fw-bold">Isi Konten</label>
                    <textarea id="summernote" name="content">{{ old('content') }}</textarea>
                    @error('content') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <input type="hidden" name="image" id="image_filename">

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary px-4">Simpan Berita</button>
                    <a href="{{ route('posts.index') }}" class="btn btn-light border px-4">Batal</a>
                </div>
            </form> 
        </div>
    </div>
</div>
@endsection

@section('page-script')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        // Konfigurasi Summernote
        $('#summernote').summernote({
            placeholder: 'Tulis isi berita secara lengkap di sini...',
            tabsize: 2,
            height: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    uploadImage(files[0]);
                }
            }
        });

        // Fungsi AJAX Upload
        function uploadImage(file) {
            let formData = new FormData();
            formData.append("image", file);

            $.ajax({
                url: "{{ route('posts.uploadImage') }}",
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
        
    $('#summernote').summernote('insertImage', response.url);
    
    // 2. TANGKAP PATH-NYA: Kita simpan path relatifnya ke input hidden
    // Karena di controller kamu return 'filename', pastikan ini sinkron
    $('#image_filename').val(response.filename); 
},
                error: function(data) {
                    alert("Gagal upload gambar. Cek koneksi atau ukuran file.");
                    console.log(data);
                }
            });
        }
    });
</script>
@endsection