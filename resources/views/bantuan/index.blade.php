@extends('layouts.app')

@section('content')

<div class="help-wrapper">

    <!-- HEADER -->
    <div class="premium-card">

        <h2 class="page-title">
            <i class="bi bi-book-half"></i>
            Pusat Bantuan Frozeria
        </h2>

        <p class="page-subtitle">
            Panduan penggunaan sistem inventaris frozen food Frozeria.
        </p>

    </div>

    <!-- PANDUAN PENGGUNAAN -->
    <div class="premium-card mt-4">

        <h3 class="guide-title">
            Panduan Penggunaan Sistem
        </h3>

        <!-- TAMBAH BARANG -->
        <div class="guide-box">

            <h5>Cara menambah barang baru</h5>

            <div class="guide-step">
                <span>1</span>
                <p>
                    Buka halaman <strong>Dashboard</strong>,
                    klik tombol <strong>+ Tambah Barang</strong>
                    di kanan atas.
                </p>
            </div>

            <div class="guide-step">
                <span>2</span>
                <p>
                    Unggah foto barang (opsional), lalu isi formulir:
                    nama, kategori, satuan, jumlah stok, harga,
                    dan informasi lainnya.
                </p>
            </div>

            <div class="guide-step">
                <span>3</span>
                <p>
                    Klik <strong>Simpan Barang</strong>.
                    Barang akan muncul di daftar dashboard.
                </p>
            </div>

        </div>

        <!-- UPDATE STOK -->
        <div class="guide-box">

            <h5>Cara update stok barang masuk</h5>

            <div class="guide-step">
                <span>1</span>
                <p>
                    Temukan barang di dashboard menggunakan
                    kolom pencarian atau filter kategori.
                </p>
            </div>

            <div class="guide-step">
                <span>2</span>
                <p>
                    Klik tombol <strong>Edit</strong>
                    pada baris barang tersebut.
                </p>
            </div>

            <div class="guide-step">
                <span>3</span>
                <p>
                    Ubah nilai <strong>Jumlah stok</strong>
                    sesuai kondisi saat ini, lalu klik
                    <strong>Simpan Barang</strong>.
                </p>
            </div>

        </div>

        <!-- KATEGORI -->
        <div class="guide-box">

            <h5>Cara mengelola kategori</h5>

            <div class="guide-step">
                <span>1</span>
                <p>
                    Buka halaman <strong>Kategori</strong>
                    dari navigasi atas.
                </p>
            </div>

            <div class="guide-step">
                <span>2</span>
                <p>
                    Tambah, edit, atau hapus kategori
                    sesuai kebutuhan toko.
                </p>
            </div>

            <div class="guide-step">
                <span>3</span>
                <p>
                    Menghapus kategori tidak akan menghapus barang,
                    barang akan menjadi tidak berkategori.
                </p>
            </div>

        </div>

        <!-- INFORMASI -->
        <div class="guide-note">

            <i class="bi bi-info-circle"></i>

            <p>
                Satuan barang diisi bebas sesuai kebutuhan —
                misalnya: pcs, pack, box, kg, liter,
                dan lain-lain.
            </p>

        </div>

    </div>

</div>

<style>

.help-wrapper{
    max-width:1200px;
    margin:auto;
    padding:20px;
}

.page-title{
    font-size:30px;
    font-weight:700;
    color:white;
    margin-bottom:10px;
}

.page-subtitle{
    color:#94a3b8;
    margin-bottom:0;
}

.premium-card{
    background:#0f172a;
    border:1px solid rgba(255,255,255,.08);
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.guide-title{
    color:white;
    font-size:26px;
    font-weight:700;
    margin-bottom:25px;
}

.guide-box{
    background:#111827;
    border:1px solid rgba(255,255,255,.08);
    border-radius:16px;
    padding:24px;
    margin-bottom:20px;
}

.guide-box h5{
    color:white;
    font-weight:700;
    margin-bottom:20px;
}

.guide-step{
    display:flex;
    gap:15px;
    align-items:flex-start;
    margin-bottom:15px;
}

.guide-step:last-child{
    margin-bottom:0;
}

.guide-step span{
    width:34px;
    height:34px;
    min-width:34px;
    border-radius:8px;
    background:#1e293b;
    border:1px solid rgba(255,255,255,.15);
    color:white;
    font-weight:700;
    display:flex;
    align-items:center;
    justify-content:center;
}

.guide-step p{
    margin:0;
    color:#cbd5e1;
    line-height:1.7;
}

.guide-note{
    display:flex;
    align-items:center;
    gap:12px;
    background:#111827;
    border:1px solid rgba(255,255,255,.08);
    border-radius:14px;
    padding:18px 20px;
}

.guide-note i{
    color:#60a5fa;
    font-size:22px;
}

.guide-note p{
    margin:0;
    color:#cbd5e1;
}

.mt-4{
    margin-top:24px;
}

@media (max-width:768px){

    .premium-card{
        padding:20px;
    }

    .guide-title{
        font-size:22px;
    }

    .page-title{
        font-size:24px;
    }

}

</style>

@endsection
