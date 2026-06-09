```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Frozeria</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body class="font-['Inter'] min-h-screen bg-slate-950 overflow-x-hidden">

    <!-- Aurora Background -->
    <div class="fixed inset-0">

        <div class="absolute -top-64 -left-64 w-[800px] h-[800px] bg-blue-600/20 rounded-full blur-[220px]"></div>

        <div class="absolute top-1/3 -right-64 w-[700px] h-[700px] bg-cyan-500/20 rounded-full blur-[220px]"></div>

        <div class="absolute -bottom-64 left-1/3 w-[700px] h-[700px] bg-indigo-600/20 rounded-full blur-[220px]"></div>

    </div>

    <div class="relative min-h-screen flex items-center justify-center p-6">

        <div
            class="w-full max-w-7xl rounded-[40px] overflow-hidden border border-white/10 bg-white/5 backdrop-blur-2xl shadow-[0_40px_120px_rgba(0,0,0,.55)]">

            <div class="grid lg:grid-cols-2 min-h-[850px]">

                <!-- LEFT -->
                <div class="hidden lg:flex flex-col justify-between p-20 text-white">

                    <div>

                        <!-- Logo -->
                        <img
                            src="{{ asset('images/gudangku.png') }}"
                            alt="GudangKu"
                            class="w-64 drop-shadow-[0_20px_50px_rgba(0,0,0,.4)]">

                        <!-- Badge -->
                        <div class="mt-12">

                            <span
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-blue-400/20 bg-blue-500/10 text-blue-300 text-sm font-semibold">

                                ✦ Smart Inventory Platform

                            </span>

                        </div>

                        <!-- Heading -->
                        <h1
                            class="mt-8 text-5xl xl:text-6xl font-black leading-[0.95] tracking-tight">

                            Kelola
                            Inventaris
                            Lebih
                            Modern

                        </h1>

                        <p
                            class="mt-8 text-xl text-slate-300 max-w-xl leading-relaxed">

                            Sistem manajemen inventaris modern untuk perusahaan,
                            toko, gudang, dan UMKM dengan monitoring stok,
                            transaksi, supplier, serta laporan secara real-time.

                        </p>

                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4">

                        <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
                            <div class="text-3xl font-black">24/7</div>
                            <div class="text-slate-400 text-sm mt-1">
                                Monitoring
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
                            <div class="text-3xl font-black">100%</div>
                            <div class="text-slate-400 text-sm mt-1">
                                Secure Data
                            </div>
                        </div>

                        <div class="rounded-3xl bg-white/5 border border-white/10 p-6">
                            <div class="text-3xl font-black">Realtime</div>
                            <div class="text-slate-400 text-sm mt-1">
                                Tracking
                            </div>
                        </div>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="bg-white flex items-center justify-center p-8 lg:p-20">

                    <div class="w-full max-w-md">

                        <!-- Mobile Logo -->
                        <div class="lg:hidden text-center mb-10">

                            <img
                                src="{{ asset('images/logo-gudangku.png') }}"
                                alt="GudangKu"
                                class="w-56 mx-auto">

                        </div>

                        <!-- Login Header -->
                        <span
                            class="inline-flex px-4 py-2 rounded-full bg-blue-50 text-blue-700 text-sm font-semibold">

                            Secure Login

                        </span>

                        <h2
                            class="mt-5 text-5xl font-black tracking-tight text-slate-900">

                            Selamat Datang

                        </h2>

                        <p class="mt-3 text-slate-500 mb-10">

                            Masuk untuk mengakses dashboard Frozeria.

                        </p>

                        @if ($errors->any())
                            <div
                                class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4">

                                @foreach ($errors->all() as $error)
                                    <div class="text-red-600 text-sm">
                                        • {{ $error }}
                                    </div>
                                @endforeach

                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email -->
                            <div class="mb-5">

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="Masukkan email"
                                    class="w-full h-14 px-5 rounded-2xl border border-slate-300 bg-slate-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition">

                            </div>

                            <!-- Password -->
                            <div class="mb-6">

                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Password
                                </label>

                                <div class="relative">

                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        required
                                        placeholder="Masukkan password"
                                        class="w-full h-14 px-5 pr-16 rounded-2xl border border-slate-300 bg-slate-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 outline-none transition">

                                    <button
                                        type="button"
                                        onclick="togglePassword()"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">

                                        Show

                                    </button>

                                </div>

                            </div>

                            <!-- Remember -->
                            <div class="flex justify-between items-center mb-8">

                                <label class="inline-flex items-center gap-3 text-slate-600">

                                    <input
                                        type="checkbox"
                                        name="remember"
                                        class="rounded border-slate-300">

                                    <span>Remember Me</span>

                                </label>

                            </div>

                            <!-- Button -->
                            <button
                                type="submit"
                                class="w-full h-14 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-semibold transition-all duration-300 shadow-xl">

                                Masuk ke Dashboard

                            </button>

                        </form>

                        <div
                            class="mt-10 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">

                            © {{ date('Y') }} Frozeria.
                            All rights Naufal Hibatullah.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');

            input.type =
                input.type === 'password'
                ? 'text'
                : 'password';
        }
    </script>

</body>
</html>
```
