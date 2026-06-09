@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="detail-container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <span class="page-badge">
                DETAIL BARANG
            </span>

            <h1 class="page-title">
                {{ $barang->nama_barang }}
            </h1>

            <p class="page-subtitle">
                Informasi lengkap produk dalam inventaris GudangKu
            </p>

        </div>

        <a href="{{ route('dashboard') }}"
           class="btn-back">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-4">

            <div class="image-card">

                @if($barang->foto)

                    <img src="{{ asset('storage/'.$barang->foto) }}"
                         class="product-image"
                         alt="{{ $barang->nama_barang }}">

                @else

                    <img src="https://placehold.co/600x600/0f172a/ffffff?text=No+Image"
                         class="product-image"
                         alt="No Image">

                @endif

            </div>

        </div>

        <div class="col-lg-8">

            <div class="info-card">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                    <div>

                        <span class="category-badge">
                            <i class="bi bi-tags-fill"></i>
                            {{ $barang->kategori->nama_kategori }}
                        </span>

                        <h2 class="product-title mt-3">
                            {{ $barang->nama_barang }}
                        </h2>

                    </div>

                    @if($barang->stok <= 0)

                        <span class="status-badge danger">
                            Stok Habis
                        </span>

                    @elseif($barang->stok <= $barang->stok_minimum)

                        <span class="status-badge warning">
                            Stok Menipis
                        </span>

                    @else

                        <span class="status-badge success">
                            Stok Aman
                        </span>

                    @endif

                </div>

                <div class="row g-3 mt-3">

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Jumlah Stok</small>

                            <h4>
                                {{ $barang->stok }}
                                {{ $barang->satuan }}
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Stok Minimum</small>

                            <h4>
                                {{ $barang->stok_minimum }}
                                {{ $barang->satuan }}
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Harga Jual</small>

                            <h4>
                                Rp {{ number_format($barang->harga_jual,0,',','.') }}
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Harga Beli</small>

                            <h4>
                                Rp {{ number_format($barang->harga_beli,0,',','.') }}
                            </h4>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Berat / Ukuran</small>

                            <h4>{{ $barang->berat }}</h4>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="mini-card">

                            <small>Lokasi Simpan</small>

                            <h4>{{ $barang->lokasi_simpan }}</h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="description-card">

        <h5 class="mb-3">
            <i class="bi bi-card-text me-2"></i>
            Deskripsi Barang
        </h5>

        <p class="mb-0">
            {{ $barang->deskripsi }}
        </p>

    </div>

</div>


</div>

<style>

.detail-container{
    background:#0f172a;
    border-radius:30px;
    padding:35px;
    border:1px solid rgba(255,255,255,.08);
}

.page-badge{
    background:rgba(37,99,235,.15);
    color:#60a5fa;
    padding:8px 14px;
    border-radius:999px;
    font-size:.75rem;
    font-weight:700;
}

.page-title{
    color:white;
    font-size:3rem;
    font-weight:800;
    margin-top:12px;
}

.page-subtitle{
    color:#94a3b8;
}

.btn-back{
    text-decoration:none;
    background:#1e293b;
    color:white;
    padding:12px 20px;
    border-radius:14px;
    font-weight:600;
}

.image-card,
.info-card,
.description-card{
    background:#111c34;
    border:1px solid rgba(255,255,255,.05);
    border-radius:24px;
    padding:24px;
}

.product-image{
    width:100%;
    height:420px;
    object-fit:cover;
    border-radius:20px;
}

.category-badge{
    background:rgba(59,130,246,.15);
    color:#93c5fd;
    padding:10px 18px;
    border-radius:14px;
    display:inline-flex;
    gap:8px;
    align-items:center;
    font-weight:700;
}

.product-title{
    color:white;
    font-weight:800;
}

.status-badge{
    padding:10px 18px;
    border-radius:12px;
    font-weight:700;
}

.success{
    background:rgba(34,197,94,.15);
    color:#4ade80;
}

.warning{
    background:rgba(245,158,11,.15);
    color:#fbbf24;
}

.danger{
    background:rgba(239,68,68,.15);
    color:#f87171;
}

.mini-card{
    background:#0f172a;
    padding:20px;
    border-radius:18px;
    border:1px solid rgba(255,255,255,.05);
}

.mini-card small{
    color:#94a3b8;
}

.mini-card h4{
    color:white;
    font-weight:700;
    margin-top:8px;
}

.description-card h5{
    color:white;
}

.description-card p{
    color:#cbd5e1;
    line-height:1.8;
}

</style>

@endsection
