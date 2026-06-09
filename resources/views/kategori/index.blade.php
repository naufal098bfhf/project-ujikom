@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

    <span class="page-badge">
        MANAJEMEN KATEGORI
    </span>

    <h1 class="dashboard-title mt-2 mb-1">
        Data Kategori
    </h1>

    <p class="dashboard-subtitle mb-0">
        Kelola kategori produk GudangKu secara profesional
    </p>

</div>

<a href="{{ route('kategori.create') }}"
   class="btn btn-add">

    <i class="bi bi-plus-circle-fill me-2"></i>
    Tambah Kategori

</a>

</div>

@if(session('success'))

<div class="alert custom-alert"
     id="success-alert">


<i class="bi bi-check-circle-fill me-2"></i>

{{ session('success') }}

</div>

@endif

<div class="premium-card">

<!-- Search -->

<form action="{{ route('kategori.index') }}"
      method="GET">

    <div class="row g-3 mb-4">

        <div class="col-md-10">

            <input type="text"
                   name="search"
                   class="form-control custom-input"
                   placeholder="Cari kategori..."
                   value="{{ request('search') }}">

        </div>

        <div class="col-md-2">

            <button type="submit"
                    class="btn btn-search w-100">

                <i class="bi bi-search me-2"></i>
                Cari

            </button>

        </div>

    </div>

</form>

<!-- Total -->

<div class="info-box mb-4">

    <div>

        <div class="info-label">
            Total Kategori
        </div>

        <div class="info-value">

            {{ $kategoris->count() }}

        </div>

    </div>

    <div class="info-icon">

        <i class="bi bi-tags-fill"></i>

    </div>

</div>
<!-- Table -->

<div class="table-responsive">

    <table class="table premium-table align-middle">

        <thead>

            <tr>

                <th width="90">No</th>
                <th width="400">Nama Kategori</th>
                <th width="220">Jumlah Barang</th>
                <th width="220">Dibuat</th>
                <th width="180" class="aksi-header">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($kategoris as $kategori)

            <tr>

                <td>
                    <span class="number-badge">
                        {{ $loop->iteration }}
                    </span>
                </td>

                <td>
                    <span class="category-badge">
                        <i class="bi bi-tags-fill"></i>
                        {{ $kategori->nama_kategori }}
                    </span>
                </td>

                <td>
                    <span class="text-info fw-semibold">
                        {{ $kategori->barangs_count }}
                    </span>
                    Barang
                </td>

                <td>
                    {{ $kategori->created_at->format('d M Y') }}
                </td>

                <td class="aksi-cell">

                    <div class="aksi-wrapper">

                        <a href="{{ route('kategori.edit', $kategori->id) }}"
                           class="action-btn edit-btn">

                            <i class="bi bi-pencil-fill"></i>

                        </a>

                        <form action="{{ route('kategori.destroy', $kategori->id) }}"
      method="POST"
      class="delete-form d-inline"
      data-nama="{{ $kategori->nama_kategori }}">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="action-btn delete-btn">

                                <i class="bi bi-trash-fill"></i>

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5"
                    class="text-center py-5 text-secondary">

                    <i class="bi bi-inbox fs-1 d-block mb-3"></i>

                    Belum ada data kategori

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>
<!-- Footer Statistik -->
<div class="kategori-footer">

    <i class="bi bi-tags-fill me-2"></i>

    <strong>{{ $kategoris->count() }}</strong>
    kategori terdaftar

</div>
</div>

<style>

.aksi-header{

    text-align:center;

    padding-left:0 !important;

    padding-right:0 !important;
}

.aksi-cell{

    text-align:center;

    padding-left:0 !important;

    padding-right:0 !important;
}

.aksi-wrapper{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:14px;

    min-width:140px;

    margin:auto;
}

.page-badge{
    display:inline-block;
    background:rgba(37,99,235,.15);
    color:#60a5fa;
    padding:8px 14px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:700;
}

.dashboard-title{
    color:white;
    font-weight:800;
}

.dashboard-subtitle{
    color:#94a3b8;
}

.premium-card{
    background:#0f172a;
    border:1px solid rgba(255,255,255,.08);
    border-radius:28px;
    padding:30px;
}

.custom-input{
    background:#1e293b !important;
    border:1px solid #334155 !important;
    color:white !important;
    border-radius:14px;
    padding:14px 16px;
}

.custom-input:focus{
    box-shadow:0 0 0 4px rgba(37,99,235,.15)!important;
    border-color:#2563eb!important;
}

.btn-add{
    background:linear-gradient(135deg,#2563eb,#06b6d4);
    color:white;
    border:none;
    padding:12px 22px;
    border-radius:14px;
    font-weight:700;
}

.btn-search{
    background:#2563eb;
    color:white;
    border:none;
    border-radius:14px;
    height:100%;
}

.info-box{
    background:#111c34;
    border:1px solid rgba(255,255,255,.06);
    border-radius:20px;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.info-label{
    color:#94a3b8;
}

.info-value{
    font-size:2rem;
    font-weight:800;
    color:white;
}

.info-icon{
    font-size:2rem;
    color:#60a5fa;
}

.premium-table tbody td{

    background:
    linear-gradient(
    145deg,
    #0f172a,
    #1e293b
    ) !important;

    color:#f8fafc !important;

    border:none !important;

    padding:20px 18px;
}

.premium-table thead th{

    background:
    linear-gradient(
        90deg,
        #0f172a,
        #172554
    );

    color:#ffffff !important;

    border:none;

    padding:22px;

    font-weight:700;

    font-size:1rem;

    text-transform:uppercase;

    letter-spacing:.5px;
}

.premium-table tbody tr{

    transition:.3s ease;
}

.premium-table{
    border-collapse:separate;
    border-spacing:0 12px;
}

.premium-table tbody tr td:first-child{
    border-radius:14px 0 0 14px;
}

.premium-table tbody tr td:last-child{
    border-radius:0 14px 14px 0;
}

.category-badge{

    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:12px 22px;

    border-radius:16px;

    background:
    linear-gradient(
        135deg,
        rgba(37,99,235,.25),
        rgba(6,182,212,.15)
    );

    color:#ffffff;

    border:1px solid rgba(96,165,250,.25);

    font-weight:700;

    font-size:1rem;

    box-shadow:
    0 8px 25px rgba(37,99,235,.20);
}

.category-badge i{

    font-size:1.1rem;

    color:#60a5fa;

    text-shadow:
    0 0 12px rgba(96,165,250,.8);
}

.number-badge{
    width:42px;
    height:42px;
    border-radius:50%;
    background:#1e293b;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    box-shadow:0 4px 15px rgba(0,0,0,.2);
}

.btn-action{
    width:40px;
    height:40px;
    border-radius:12px;
}

.custom-alert{
    background:#16a34a;
    color:white;
    border:none;
    border-radius:16px;
}

.number-badge{

    width:54px;
    height:54px;

    border-radius:50%;

    background:
    linear-gradient(
    135deg,
    #1e293b,
    #334155
    );

    color:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-weight:800;
    font-size:1.1rem;

    box-shadow:
    0 10px 25px rgba(0,0,0,.35);
}
.action-btn{

    width:52px;
    height:52px;

    border:none;

    border-radius:18px;

    display:flex;
    align-items:center;
    justify-content:center;

    text-decoration:none;

    transition:.35s ease;

    overflow:hidden;
}

.action-btn i{

    color:white;

    font-size:1.15rem;
}

/* EDIT */

.edit-btn{

    background:
    linear-gradient(
        135deg,
        #fbbf24,
        #f59e0b
    );

    box-shadow:
    0 10px 25px rgba(245,158,11,.40);
}

.edit-btn:hover{

    transform:
    translateY(-4px)
    scale(1.08);

    box-shadow:
    0 18px 35px rgba(245,158,11,.55);
}

/* DELETE */

.delete-btn{

    background:
    linear-gradient(
        135deg,
        #ef4444,
        #dc2626
    );

    box-shadow:
    0 10px 25px rgba(239,68,68,.40);
}

.delete-btn:hover{

    transform:
    translateY(-4px)
    scale(1.08);

    box-shadow:
    0 18px 35px rgba(239,68,68,.55);
}

</style>

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.delete-form').forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            let nama = this.dataset.nama;

            Swal.fire({

                title: 'Hapus kategori?',

                html: `
                    <div style="text-align:left">
                        Data <strong>${nama}</strong> akan dihapus secara permanen dari sistem.
                        <br><br>
                        Tindakan ini tidak dapat dibatalkan.
                    </div>
                `,

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Ya, Hapus',

                cancelButtonText: 'Batal',

                reverseButtons: true,

                confirmButtonColor: '#dc2626',

                cancelButtonColor: '#6b7280',

                background: '#ffffff',

                color: '#111827'

            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});

</script>
@endsection
