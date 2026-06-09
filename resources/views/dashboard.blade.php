@extends('layouts.app')

@section('content')

<div class="container-fluid">
<!-- Header Dashboard -->
<div class="row align-items-center mb-4">

    <div class="col-lg-8">

        <h1 class="fw-bold mb-2">
            Dashboard Frozeria
        </h1>

        <p class="text-secondary mb-0">
            Selamat datang kembali,
            <span class="fw-bold text-white">
                {{ Auth::user()->name }}
            </span>
        </p>

    </div>

    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">

        <a href="{{ route('barang.create') }}"
           class="btn btn-primary btn-lg">

            <i class="bi bi-plus-circle me-2"></i>
            Tambah Barang

        </a>

    </div>

</div>

<!-- Statistik -->
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">
                            Total Barang
                        </div>

                        <h2 class="fw-bold mt-2 mb-0">
                            {{ $totalBarang }}
                        </h2>

                    </div>

                    <i class="bi bi-box-seam stat-icon text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="card dashboard-card h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-secondary">
                            Total Kategori
                        </div>

                        <h2 class="fw-bold mt-2 mb-0">
                            {{ $totalKategori }}
                        </h2>

                    </div>

                    <i class="bi bi-tags stat-icon text-info"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="card dashboard-card border-warning h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-warning">
                            Stok Menipis
                        </div>

                        <h2 class="fw-bold mt-2 mb-0">
                            {{ $stokMenipis }}
                        </h2>

                    </div>

                    <i class="bi bi-exclamation-triangle-fill stat-icon text-warning"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-6 col-xl-3">

        <div class="card dashboard-card border-danger h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <div class="text-danger">
                            Stok Habis
                        </div>

                        <h2 class="fw-bold mt-2 mb-0">
                            {{ $stokHabis }}
                        </h2>

                    </div>

                    <i class="bi bi-x-circle-fill stat-icon text-danger"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Search -->
<div class="card dashboard-card mb-4">

    <div class="card-body">

        <form method="GET"
              action="{{ route('dashboard') }}">

            <div class="row g-3">

                <div class="col-lg-6">

                    <label class="form-label text-secondary">
                        Cari Barang
                    </label>

                    <div class="position-relative">

    <input
        type="text"
        id="searchInput"
        name="search"
        value="{{ request('search') }}"
        autocomplete="off"
        class="form-control custom-input"
        placeholder="Masukkan nama barang...">

</div>

                </div>

                <div class="col-lg-4">

                    <label class="form-label text-secondary">
                        Kategori
                    </label>

                   <select
    id="kategoriSelect"
    name="kategori"
    class="form-select custom-input">

    <option value="">
        Semua Kategori
    </option>

    @foreach($kategoris as $kategori)

    <option value="{{ $kategori->id }}"
        {{ request('kategori') == $kategori->id ? 'selected' : '' }}>

        {{ $kategori->nama_kategori }}

    </option>

    @endforeach

</select>

                </div>

                <div class="col-lg-2 d-flex align-items-end">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">

                        <i class="bi bi-search me-2"></i>
                        Cari

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- Data Barang -->
<div class="card dashboard-card">

    <div class="card-header bg-transparent border-secondary">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="bi bi-box-seam me-2"></i>

                Data Barang

            </h5>

            <span class="badge bg-primary">

               {{ $barangs->total() }} Barang

            </span>

        </div>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-dark table-hover align-middle mb-0">

                <thead>

                    <tr>

                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Harga</th>
                        <th width="220" class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($barangs as $barang)

                    <tr>

                        <td class="fw-semibold">
                            {{ $barang->nama_barang }}
                        </td>

                        <td>

                            <span class="badge bg-primary">

                                {{ $barang->kategori->nama_kategori }}

                            </span>

                        </td>

                        <td>

                            @if($barang->stok == 0)

                                <span class="badge bg-danger">
                                    Stok Habis
                                </span>

                            @elseif($barang->stok <= 5)

                                <span class="badge bg-warning text-dark">
                                    {{ $barang->stok }}
                                </span>

                            @else

                                <span class="badge bg-success">
                                    {{ $barang->stok }}
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $barang->satuan }}
                        </td>

                        <td>

                            Rp {{ number_format($barang->harga_jual,0,',','.') }}

                        </td>

                        <td>

                           <div class="action-buttons">

    <a href="{{ route('barang.show',$barang->id) }}"
       class="action-btn view-btn">

        <i class='bx bx-show-alt'></i>

    </a>

    <a href="{{ route('barang.edit',$barang->id) }}"
       class="action-btn edit-btn">

        <i class='bx bx-edit-alt'></i>

    </a>

   <form action="{{ route('barang.destroy',$barang->id) }}"
      method="POST"
      class="delete-form"
      data-nama="{{ $barang->nama_barang }}">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="action-btn delete-btn">

        <i class='bx bx-trash'></i>

    </button>

</form>

</div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center py-5">

                            <i class="bi bi-inbox fs-1 d-block mb-3"></i>

                            Belum ada data barang

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>
            <div class="d-flex justify-content-between align-items-center p-4 border-top">

    <div class="text-secondary">

        Menampilkan
        {{ $barangs->firstItem() ?? 0 }}
        -
        {{ $barangs->lastItem() ?? 0 }}
        dari
        {{ $barangs->total() }}
        barang

    </div>

    <div>
        {{ $barangs->links() }}
    </div>

</div>

        </div>

    </div>

</div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi Hapus
    document.querySelectorAll('.delete-form').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            let namaBarang = this.dataset.nama;

            Swal.fire({
                title: 'Hapus barang?',
                html: `
                    Data <b>${namaBarang}</b> akan dihapus secara permanen dari sistem.<br><br>
                    Tindakan ini tidak dapat dibatalkan.
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#64748b'
            }).then((result) => {

                if(result.isConfirmed){
                    form.submit();
                }

            });

        });

    });

    // Auto Search Barang
    const searchInput = document.getElementById('searchInput');

    if(searchInput){

        let timer;

        searchInput.addEventListener('input', function(){

            clearTimeout(timer);

            timer = setTimeout(() => {

                this.form.submit();

            }, 300);

        });

    }

    // Auto Filter Kategori
    const kategoriSelect = document.getElementById('kategoriSelect');

    if(kategoriSelect){

        kategoriSelect.addEventListener('change', function(){

            this.form.submit();

        });

    }

});
</script>

@endsection
