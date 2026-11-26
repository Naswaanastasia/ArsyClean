<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk ke Akun - ArsyClean Laundry</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* Kata "CLEAN" samar di belakang, sama seperti halaman utama */
        .ghost {
            position: fixed;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: min(32vw, 380px);
            font-weight: 800;
            letter-spacing: -.03em;
            color: #DCE9FB;
            pointer-events: none;
            user-select: none;
            z-index: 0;
        }

        a:focus-visible, button:focus-visible {
            outline: 2px solid #0F2A5C;
            outline-offset: 3px;
        }
    </style>
</head>
<body class="bg-[#EEF5FF] text-[#0F2A5C] min-h-screen flex flex-col p-4 sm:p-6 lg:p-8">

    <div class="ghost" aria-hidden="true">CLEAN</div>

    <!-- Main Login Card -->
    <main class="relative z-10 flex-1 flex items-center justify-center">
        <div class="w-full max-w-xl bg-white rounded-3xl border border-[#D3E1F5] shadow-[0_24px_60px_-24px_rgba(40,90,170,.35)] p-8 sm:p-10">

            <div class="mb-8">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight">ArsyClean<sup class="text-xs font-medium ml-0.5">°</sup></a>

                <h1 class="mt-6 text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Masuk ke akun Anda
                </h1>
            </div>

            <!-- Error Notification -->
            @if(isset($errors) && $errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold space-y-1">
                    <div class="font-bold flex items-center gap-2">
                        <span>⚠️</span> Gagal masuk:
                    </div>

                    <ul class="list-disc list-inside text-xs pl-2 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

           <form id="loginForm" action="{{ route('login.process') }}" method="POST" class="space-y-5" novalidate>
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-bold mb-1.5">
                        Alamat email <span class="text-red-500">*</span>
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="nama@email.com"
                           class="w-full px-4 py-3.5 bg-[#F6FAFF] border border-[#D3E1F5] rounded-2xl text-base font-medium placeholder:text-[#9AA9C4] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2F5FD0] focus:border-transparent transition">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-bold mb-1.5">
                        Kata sandi <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               placeholder="Masukkan kata sandi Anda"
                               class="w-full pl-4 pr-12 py-3.5 bg-[#F6FAFF] border border-[#D3E1F5] rounded-2xl text-base font-medium placeholder:text-[#9AA9C4] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2F5FD0] focus:border-transparent transition">

                        <button type="button"
                                id="togglePasswordBtn"
                                onclick="togglePasswordVisibility()"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-[#5B6B8C] hover:text-[#0F2A5C] text-sm font-bold">
                            👁️
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2.5 text-[#5B6B8C] cursor-pointer">
                        <input type="checkbox"
                               name="remember"
                               class="w-4 h-4 rounded text-[#2F5FD0] focus:ring-[#2F5FD0] border-[#D3E1F5]">

                        <span class="font-medium text-xs sm:text-sm">
                            Ingat saya di perangkat ini
                        </span>
                    </label>
                </div>

                <!-- Login Button -->
                <button type="submit"
                        class="w-full py-4 bg-[#0F2A5C] hover:bg-[#1B3F85] text-white font-bold text-base rounded-full transition">
                    Masuk sekarang
                </button>
            </form>

            <!-- Link Registrasi -->
            <div class="mt-6 pt-5 border-t border-[#D3E1F5] text-center text-sm text-[#5B6B8C]">
                Belum memiliki akun pelanggan?

                <a href="{{ route('register') }}"
                   class="font-bold text-[#2F5FD0] hover:underline ml-1">
                    Daftar di sini
                </a>
            </div>

            <!-- Quick Demo Testing Credentials -->
            <div class="mt-6 pt-4 border-t border-[#D3E1F5] text-xs">

                <span class="text-[11px] font-semibold text-[#5B6B8C] block mb-2 text-center">
                    Akses cepat pengujian role
                </span>

                <div class="grid grid-cols-3 gap-2">

                    <button type="button"
                            onclick="isiAkun('pelanggan@gmail.com', 'password123')"
                            class="p-2.5 rounded-full border border-[#D3E1F5] bg-[#F6FAFF] hover:bg-[#CFE0FF] text-center font-bold text-xs transition">
                        Pelanggan
                    </button>

                    <button type="button"
                            onclick="isiAkun('admin@gmail.com', 'admin123')"
                            class="p-2.5 rounded-full border border-[#D3E1F5] bg-[#F6FAFF] hover:bg-[#CFE0FF] text-center font-bold text-xs transition">
                        Admin
                    </button>

                    <button type="button"
                            onclick="isiAkun('owner@gmail.com', 'owner123')"
                            class="p-2.5 rounded-full border border-[#D3E1F5] bg-[#F6FAFF] hover:bg-[#CFE0FF] text-center font-bold text-xs transition">
                        Owner
                    </button>

                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full max-w-5xl mx-auto pt-4 text-center text-xs text-[#5B6B8C]">
        &copy; {{ date('Y') }} ArsyClean Laundry. Sistem Layanan Pengelolaan Laundry Terintegrasi.
    </footer>

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function togglePasswordVisibility() {
            const pass = document.getElementById('password');
            pass.type = pass.type === 'password' ? 'text' : 'password';
        }

        function isiAkun(email, pass) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
        }

        document.getElementById('loginForm').addEventListener('submit', function (e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            const emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email);
            const jumlahAngka = (password.match(/[0-9]/g) || []).length;
            const jumlahKapital = (password.match(/[A-Z]/g) || []).length;

            let pesan = '';

            if (email === '') {
                pesan = 'Email wajib diisi.';
            } else if (!emailValid) {
                pesan = 'Format email belum lengkap, contoh: nama@gmail.com';
            } else if (password === '') {
                pesan = 'Kata sandi wajib diisi.';
            } else if (jumlahAngka < 6 || jumlahKapital < 2) {
                pesan = 'Kata sandi harus berisi minimal 6 angka dan 2 huruf besar.';
            }

            if (pesan !== '') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Periksa kembali',
                    text: pesan,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0F2A5C'
                });
            }
        });
    </script>
</body>
</html>