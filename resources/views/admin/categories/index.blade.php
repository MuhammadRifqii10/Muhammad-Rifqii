@extends('admin.dashboard')

@section('content')

<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Kategori</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 10px">No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="category-table-body">
                    <tr>
                        <td colspan="3" class="text-center">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Panggil fungsi untuk mengambil data saat halaman siap
    fetchCategories();

    // Fungsi untuk mengambil data dari API
    async function fetchCategories() {
        try {
            const response = await fetch('/api/category');
            const result = await response.json();
            
            const tbody = document.getElementById('category-table-body');
            tbody.innerHTML = ''; // Kosongkan loading

            if (result.status && result.data.length > 0) {
                result.data.forEach((category, index) => {
                    const row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${category.name}</td>
                            <td>
                                <a href="/admin/categories/${category.id}/edit" class="btn btn-warning btn-sm">Edit</a>
                                <button class="btn btn-danger btn-sm" onclick="deleteCategory(${category.id})">Hapus</button>
                            </td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">Data tidak ditemukan</td></tr>';
            }
        } catch (error) {
            console.error("Gagal mengambil data:", error);
        }
    }
});

// 2. Fungsi Hapus via API
async function deleteCategory(id) {
    const result = await Swal.fire({
        title: "Apakah Anda yakin?",
        text: "Kategori akan dihapus secara permanen via API!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch(`/api/category/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', // Laravel butuh ini untuk keamanan
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();

            if (data.status) {
                Swal.fire("Berhasil!", "Kategori telah dihapus.", "success");
                location.reload(); // Refresh halaman untuk melihat perubahan
            }
        } catch (error) {
            Swal.fire("Error!", "Gagal menghapus data.", "error");
        }
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Cek apakah ada session 'success'
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    @endif

    // Bonus: Cek jika ada session 'error' (opsional)
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Waduh!',
            text: "{{ session('error') }}",
            timer: 3000
        });
    @endif
</script>
@endsection 