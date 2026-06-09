@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

<div class="col-xl-8 col-lg-10">

    <div class="premium-card">

        <!-- Header -->
        <div class="header-section">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <span class="badge-header">
                        KATEGORI BARANG
                    </span>

                    <h1 class="page-title">
                        Tambah Kategori
                    </h1>

                    <p class="page-subtitle">
                        Kelola kategori produk agar data inventaris lebih rapi dan terstruktur.
                    </p>

                </div>

                <div class="icon-box">

                    <i class="bi bi-tags-fill"></i>

                </div>

            </div>

        </div>

        <hr class="custom-divider">

        <!-- Form -->
        <form action="{{ route('kategori.store') }}" method="POST">

            @csrf

            <div class="mb-4">

                <label class="form-label">

                    Nama Kategori

                    <span class="text-danger">*</span>

                </label>

                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control custom-input"
                    placeholder="Contoh: Frozen Food"
                    required>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Deskripsi

                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="form-control custom-input"
                    placeholder="Tuliskan deskripsi kategori (opsional)..."></textarea>

            </div>

            <div class="button-group">

                <a href="{{ route('kategori.index') }}"
                   class="btn btn-back">

                    <i class="bi bi-arrow-left-circle me-2"></i>

                    Kembali

                </a>

                <button
                    type="submit"
                    class="btn btn-save">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    Simpan Kategori

                </button>

            </div>

        </form>

    </div>

</div>

<script>

document.querySelector('form').addEventListener('submit', function(e){

    e.preventDefault();

    let form = this;

    Swal.fire({

        title: 'Simpan Kategori?',

        text: 'Pastikan data kategori sudah benar.',

        icon: 'question',

        background:'#0f172a',

        color:'#fff',

        showCancelButton:true,

        confirmButtonColor:'#2563eb',

        cancelButtonColor:'#475569',

        confirmButtonText:'Ya, Simpan',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            Swal.fire({

                title:'Menyimpan...',

                text:'Mohon tunggu sebentar',

                background:'#0f172a',

                color:'#fff',

                allowOutsideClick:false,

                showConfirmButton:false,

                didOpen:()=>{

                    Swal.showLoading();

                }

            });

            form.submit();

        }

    });

});

</script>
</div>

<style>
.premium-card{

    background:
    linear-gradient(
        145deg,
        rgba(15,23,42,.98),
        rgba(30,41,59,.95)
    );

    border:1px solid rgba(255,255,255,.08);

    border-radius:32px;

    padding:40px;

    overflow:hidden;

    position:relative;

    backdrop-filter:blur(20px);

    box-shadow:
        0 20px 50px rgba(0,0,0,.45),
        inset 0 1px 0 rgba(255,255,255,.05);
}
.premium-card::before{

    content:'';

    position:absolute;

    top:-120px;
    right:-120px;

    width:260px;
    height:260px;

    background:
    radial-gradient(
    circle,
    rgba(37,99,235,.20),
    transparent 70%
    );

    pointer-events:none;
}

.header-section{

    position:relative;
    z-index:2;
}

.badge-header{

    display:inline-block;

    background:rgba(37,99,235,.15);

    color:#60a5fa;

    padding:8px 14px;

    border-radius:999px;

    font-size:.75rem;

    font-weight:700;

    letter-spacing:1px;

    margin-bottom:15px;
}

.page-title{

    color:white;

    font-size:2rem;

    font-weight:800;

    margin-bottom:8px;
}

.page-subtitle{

    color:#94a3b8;

    margin-bottom:0;
}

.icon-box{

    width:75px;
    height:75px;

    border-radius:22px;

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #06b6d4
    );

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:2rem;

    box-shadow:
    0 10px 25px rgba(37,99,235,.35);
}

.custom-divider{

    border-color:rgba(255,255,255,.08);

    margin:30px 0;
}

.form-label{

    color:#e2e8f0;

    font-weight:600;

    margin-bottom:10px;
}

.custom-input{

    background:#1e293b !important;

    border:1px solid #334155 !important;

    color:white !important;

    border-radius:16px;

    padding:15px 18px;

    transition:.3s;
}

.custom-input::placeholder{

    color:#94a3b8;
}

.custom-input:focus{

    background:#1e293b !important;

    color:white !important;

    border-color:#2563eb !important;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15) !important;
}

.button-group{

    display:flex;

    justify-content:flex-end;

    gap:15px;

    margin-top:30px;
}

.btn-back{

    background:transparent;

    border:1px solid #475569;

    color:#cbd5e1;

    border-radius:14px;

    padding:12px 22px;

    font-weight:600;
}

.btn-back:hover{

    background:#334155;

    color:white;
}

.btn-save{

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #06b6d4
    );

    border:none;

    color:white;

    border-radius:14px;

    padding:12px 24px;

    font-weight:700;

    box-shadow:
    0 8px 20px rgba(37,99,235,.25);
}

.btn-save:hover{

    transform:translateY(-2px);

    color:white;
}

@media(max-width:768px){

    .premium-card{

        padding:25px;
    }

    .icon-box{

        width:60px;
        height:60px;

        font-size:1.5rem;
    }

    .page-title{

        font-size:1.6rem;
    }

    .button-group{

        flex-direction:column;
    }

    .btn-back,
    .btn-save{

        width:100%;
    }

}

</style>

@endsection
