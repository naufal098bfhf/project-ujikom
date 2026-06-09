<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Frozeria - Inventory Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
          rel="stylesheet">

     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        *{
            font-family:'Inter',sans-serif;
        }
        @if(session('success'))

<script>

Swal.fire({

    icon:'success',

    title:'Berhasil',

    text:'{{ session('success') }}',

    background:'#0f172a',

    color:'#ffffff',

    confirmButtonColor:'#2563eb',

    timer:3000,

    timerProgressBar:true

});

</script>

@endif

       html,
body{

    background:#020617 !important;

    min-height:100vh;

    color:white !important;
}

body{

    background:
        radial-gradient(circle at top left,
        rgba(37,99,235,.25),
        transparent 35%),

        radial-gradient(circle at bottom right,
        rgba(6,182,212,.15),
        transparent 30%),

        #020617 !important;
}

        /* =========================
           NAVBAR
        ========================== */

        .navbar-custom{

            background:rgba(15,23,42,.95);

            backdrop-filter:blur(20px);

            border-bottom:1px solid rgba(255,255,255,.08);

            padding-top:14px;
            padding-bottom:14px;
        }

        .brand-logo{
            width:46px;
            height:46px;
            object-fit:contain;
        }

        .brand-title{
            font-size:1.05rem;
            font-weight:800;
            color:white;
        }

        .brand-subtitle{
            font-size:.72rem;
            color:#94a3b8;
        }

        /* =========================
           MENU
        ========================== */

        .nav-link{

            color:#cbd5e1 !important;

            border-radius:14px;

            padding:.75rem 1rem !important;

            transition:.3s;
        }

        .nav-link:hover{

            background:rgba(255,255,255,.08);

            color:white !important;
        }

        .nav-link.active{

            background:#2563eb;

            color:white !important;
        }

        /* =========================
           BUTTON
        ========================== */

        .btn-logout{

            border-radius:14px;

            padding:.75rem 1.2rem;

            font-weight:600;
        }

        /* =========================
           CONTENT
        ========================== */

        .content-wrapper{

    margin-top:30px;
    margin-bottom:30px;

    background:
    linear-gradient(
        145deg,
        rgba(15,23,42,.96),
        rgba(30,41,59,.96)
    ) !important;

    border:1px solid rgba(255,255,255,.08);

    border-radius:30px;

    padding:30px;

    box-shadow:
    0 10px 30px rgba(0,0,0,.30);
}

        /* =========================
           CARD DASHBOARD
        ========================== */

        .dashboard-card{

            background:#0f172a;

            border:1px solid rgba(255,255,255,.08);

            border-radius:24px;

            color:white;

            transition:.3s;
        }

        .dashboard-card:hover{

            transform:translateY(-3px);

            border-color:rgba(37,99,235,.4);
        }

        .dashboard-card .card-body{

            padding:24px;
        }

        .stat-icon{

            font-size:3rem;

            opacity:.7;
        }

        /* =========================
           FORM
        ========================== */

        .custom-input{

            background:#1e293b !important;

            border:1px solid #334155 !important;

            color:white !important;

            border-radius:14px;

            padding:.85rem 1rem;
        }

        .custom-input:focus{

            background:#1e293b !important;

            color:white !important;

            border-color:#2563eb !important;

            box-shadow:none !important;
        }

        .form-select option{

            background:#1e293b;
            color:white;
        }

        /* =========================
           TABLE
        ========================== */

        .table-dark{

            --bs-table-bg:#0f172a;

            --bs-table-hover-bg:#1e293b;
        }

        .table thead{

            background:#1e293b;
        }

        .table th{

            font-weight:700;
        }

        .table td,
        .table th{

            padding:1rem;

            border-color:#334155;
        }

        /* =========================
           BADGE
        ========================== */

        .badge{

            padding:.55rem .8rem;

            border-radius:10px;
        }

        /* =========================
           BUTTON GLOBAL
        ========================== */

        .btn{

            border-radius:12px;
        }

        .btn-primary{

            background:#2563eb;
            border:none;
        }

        .btn-primary:hover{

            background:#1d4ed8;
        }

        /* =========================
           SCROLLBAR
        ========================== */

        ::-webkit-scrollbar{
            width:10px;
        }

        ::-webkit-scrollbar-track{
            background:#020617;
        }

        ::-webkit-scrollbar-thumb{
            background:#334155;
            border-radius:10px;
        }

        ::-webkit-scrollbar-thumb:hover{
            background:#475569;
        }

        /* ====================================
   PREMIUM ACTION BUTTONS
==================================== */

.action-buttons{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
}

.action-btn{

    width:46px;
    height:46px;

    border:none;
    border-radius:16px;

    display:flex;
    align-items:center;
    justify-content:center;

    text-decoration:none;

    position:relative;

    overflow:hidden;

    transition:all .35s ease;
}

.action-btn i{
    font-size:1.15rem;
    color:white;
}

/* VIEW */

.view-btn{

    background:
    linear-gradient(
    135deg,
    #06b6d4,
    #0891b2);

    box-shadow:
    0 8px 20px rgba(6,182,212,.35);
}

.view-btn:hover{

    transform:
    translateY(-4px)
    scale(1.08);

    box-shadow:
    0 15px 35px rgba(6,182,212,.5);
}

/* EDIT */

.edit-btn{

    background:
    linear-gradient(
    135deg,
    #f59e0b,
    #f97316);

    box-shadow:
    0 8px 20px rgba(245,158,11,.35);
}

.edit-btn:hover{

    transform:
    translateY(-4px)
    scale(1.08);

    box-shadow:
    0 15px 35px rgba(245,158,11,.5);
}

/* DELETE */

.delete-btn{

    background:
    linear-gradient(
    135deg,
    #ef4444,
    #dc2626);

    box-shadow:
    0 8px 20px rgba(239,68,68,.35);
}

.delete-btn:hover{

    transform:
    translateY(-4px)
    scale(1.08);

    box-shadow:
    0 15px 35px rgba(239,68,68,.5);
}

/* ====================================
   FORM PREMIUM GUDANGKU
==================================== */

.main-box{
    background:
    linear-gradient(
    145deg,
    rgba(15,23,42,.95),
    rgba(30,41,59,.95));

    border:1px solid rgba(255,255,255,.08);

    border-radius:30px;

    padding:35px;

    box-shadow:
    0 20px 50px rgba(0,0,0,.45);
}

.form-label{
    color:#e2e8f0;
    font-size:.95rem;
    font-weight:700;
}

.form-control,
.form-select{

    background:#0f172a !important;

    color:#fff !important;

    border:1px solid #334155 !important;

    border-radius:14px;

    min-height:55px;
}

.form-control:focus,
.form-select:focus{

    background:#0f172a !important;

    color:#fff !important;

    border-color:#2563eb !important;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.15) !important;
}

.form-control::placeholder{
    color:#94a3b8;
}

.form-select option{
    background:#0f172a;
    color:white;
}

textarea.form-control{
    min-height:140px;
}

.preview-wrapper{

    width:250px;
    height:180px;

    overflow:hidden;

    border-radius:20px;

    border:2px dashed #334155;

    background:#0f172a;

    display:flex;
    align-items:center;
    justify-content:center;

    margin-bottom:15px;
}

.preview-wrapper img{

    width:100%;
    height:100%;

    object-fit:cover;
}

.btn-frozeria{

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #3b82f6);

    border:none;

    color:white;

    padding:14px 28px;

    border-radius:14px;

    font-weight:700;
}

.btn-frozeria:hover{

    transform:translateY(-2px);

    box-shadow:
    0 10px 25px rgba(37,99,235,.35);
}

.btn-cancel{

    background:#1e293b;

    color:#cbd5e1;

    padding:14px 28px;

    border-radius:14px;

    text-decoration:none;

    font-weight:600;
}

.btn-cancel:hover{

    background:#334155;

    color:white;
}

/* ====================================
   PREMIUM TABLE
==================================== */

.table-dark{

    border-collapse:separate;
    border-spacing:0;
}

.table-dark thead{

    background:
    linear-gradient(
    90deg,
    #0f172a,
    #172554);
}

.table-dark thead th{

    font-size:.95rem;

    font-weight:700;

    text-transform:uppercase;

    letter-spacing:.8px;

    color:#e2e8f0;

    padding:22px 18px;
}

.table-dark tbody tr{

    transition:.3s ease;
}

.table-dark tbody tr:hover{

    background:
    rgba(37,99,235,.12);

    transform:scale(1.003);
}

/* ====================================
   PREMIUM CARD
==================================== */

.dashboard-card{

    background:
    linear-gradient(
    145deg,
    rgba(15,23,42,.95),
    rgba(30,41,59,.95));

    border:
    1px solid rgba(255,255,255,.08);

    box-shadow:
    0 10px 35px rgba(0,0,0,.35);

    overflow:hidden;
}

.dashboard-card::before{

    content:'';

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:2px;

    background:
    linear-gradient(
    90deg,
    #2563eb,
    #06b6d4);

}

/* ====================================
   PREMIUM BADGE
==================================== */

.badge{

    border-radius:12px;

    padding:.6rem .95rem;

    font-weight:600;

    letter-spacing:.3px;
}

.badge.bg-primary{

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #3b82f6) !important;
}

.badge.bg-success{

    background:
    linear-gradient(
    135deg,
    #10b981,
    #059669) !important;
}

.badge.bg-warning{

    background:
    linear-gradient(
    135deg,
    #facc15,
    #eab308) !important;
}

.badge.bg-danger{

    background:
    linear-gradient(
    135deg,
    #ef4444,
    #dc2626) !important;
}

/* ====================================
   NAVBAR PREMIUM
==================================== */

.navbar-custom{

    background:
    rgba(15,23,42,.75);

    backdrop-filter:
    blur(25px);

    border-bottom:
    1px solid rgba(255,255,255,.06);

    box-shadow:
    0 8px 30px rgba(0,0,0,.35);
}

.nav-link{

    font-weight:600;
}

.nav-link.active{

    background:
    linear-gradient(
    135deg,
    #2563eb,
    #3b82f6);

    box-shadow:
    0 8px 20px rgba(37,99,235,.35);
}

/* ====================================
   CONTENT WRAPPER
==================================== */

.content-wrapper{

    background:
    rgba(15,23,42,.85);

    border:
    1px solid rgba(255,255,255,.05);

    backdrop-filter:
    blur(20px);

    box-shadow:
    0 20px 50px rgba(0,0,0,.45);

    border-radius:30px;
}
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-3"
               href="{{ route('dashboard') }}">

                <img src="{{ asset('images/gudangku.png') }}"
                     alt="GudangKu"
                     class="brand-logo">

                <div>

                    <div class="brand-title">
                        Frozeria
                    </div>

                    <div class="brand-subtitle">
                        Inventory Management
                    </div>

                </div>

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarNav">

                <div class="navbar-nav mx-auto gap-2">

                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">

                        <i class="bi bi-grid-fill me-2"></i>
                        Dashboard

                    </a>

                    <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
                       href="{{ route('kategori.index') }}">

                        <i class="bi bi-tags-fill me-2"></i>
                        Kategori

                    </a>

                    <a class="nav-link {{ request()->routeIs('bantuan') ? 'active' : '' }}"
                       href="{{ route('bantuan') }}">

                        <i class="bi bi-question-circle-fill me-2"></i>
                        Bantuan

                    </a>

                </div>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button class="btn btn-danger btn-logout">

                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>

    <div class="container">

        <div class="content-wrapper">

            @yield('content')

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
