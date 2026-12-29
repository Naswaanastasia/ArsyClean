<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArsyClean Laundry - Layanan Cuci Koin, Reguler & Antar-Jemput 24 Jam</title>
    <meta name="description" content="Laundry antar-jemput, cuci koin, dan reguler. Pesan dari rumah, pantau status cucian secara realtime.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #EEF5FF; --ghost: #DCE9FB; --ink: #0F2A5C; --muted: #5B6B8C; --line: #D3E1F5;
            --brand: #2F5FD0;
            --u: min(100vw / 1440, 60svh / 540);
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: var(--bg); color: var(--ink); -webkit-font-smoothing: antialiased; }
        .caps { font-size: 11px; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; }

        /* ===== HERO: cincin cucian berputar ===== */
        .ring-stage { position: relative; width: 100%; height: calc(540 * var(--u)); overflow: hidden; touch-action: pan-y; cursor: grab; user-select: none; -webkit-user-select: none; }
        .ring-stage.dragging { cursor: grabbing; }
        .ring-inner { position: absolute; left: 50%; top: 0; width: calc(1440 * var(--u)); height: 100%; transform: translateX(-50%); animation: fadeIn 1.2s ease both; }
        .ghost { position: absolute; left: 0; right: 0; top: calc(30 * var(--u)); text-align: center; font-size: calc(270 * var(--u)); font-weight: 800; letter-spacing: -.03em; line-height: 1; color: var(--ghost); pointer-events: none; }
        .floor { position: absolute; left: calc(370 * var(--u)); top: calc(462 * var(--u)); width: calc(700 * var(--u)); height: calc(46 * var(--u)); border-radius: 50%; background: radial-gradient(closest-side, rgba(40,90,170,.20), rgba(40,90,170,.08) 55%, transparent); filter: blur(3px); }
        .item { position: absolute; left: 0; top: 0; width: calc(400 * var(--u)); height: calc(400 * var(--u)); margin: calc(-200 * var(--u)); will-change: transform; }
        .item svg { width: 100%; height: 100%; overflow: visible; pointer-events: none; filter: drop-shadow(0 10px 14px rgba(30,70,140,.22)); }
        @keyframes fadeIn { from { opacity: 0; transform: translateX(-50%) translateY(24px); } to { opacity: 1; transform: translateX(-50%); } }
        @media (max-width: 820px) { :root { --u: min(100vw / 560, 60svh / 540); } }
        @media (prefers-reduced-motion: reduce) { .ring-inner { animation: none; } html { scroll-behavior: auto; } }

        .btn:focus-visible, a:focus-visible { outline: 2px solid var(--ink); outline-offset: 3px; }
    </style>
</head>
<body>

    <!-- Navigasi -->
    <nav class="sticky top-0 z-50 bg-[#EEF5FF]/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">ArsyClean<sup class="text-sm font-medium ml-0.5 align-super">°</sup></a>

            <div class="hidden md:flex items-center gap-9 caps text-[#5B6B8C]">
                <a href="#beranda" class="hover:text-[#0F2A5C] transition">Beranda</a>
                <a href="#katalog" class="hover:text-[#0F2A5C] transition">Layanan</a>
                <a href="#keunggulan" class="hover:text-[#0F2A5C] transition">Keunggulan</a>
                <a href="#cara-pesan" class="hover:text-[#0F2A5C] transition">Cara Pesan</a>
                <a href="#kontak" class="hover:text-[#0F2A5C] transition">Kontak</a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @php
                        $role = Auth::user()->role;
                        $dashRoute = match($role) {
                            'admin' => route('admin.dashboard'),
                            'owner' => route('owner.dashboard'),
                            default => route('pelanggan.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashRoute }}" class="px-5 py-2.5 bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] font-bold text-sm rounded-full transition">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 font-bold text-sm hover:text-[#2F5FD0] transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] font-bold text-sm rounded-full transition">Daftar Baru</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section id="beranda" class="pt-4 pb-16 sm:pb-24">
        <div class="ring-stage" id="ring" aria-label="Putaran contoh cucian. Geser untuk memutar.">
            <div class="ring-inner">
                <div class="ghost" aria-hidden="true">CLEAN</div>
                <div class="floor"></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="85" y="50" width="230" height="300" rx="26" fill="#fff"/><path d="M85 118h230"/><circle cx="125" cy="84" r="13" fill="#9DC1F7"/><rect x="232" y="76" width="54" height="16" rx="8" fill="#D3E1F5"/><circle cx="200" cy="236" r="82" fill="#D3E1F5"/><circle cx="200" cy="236" r="64" fill="#CFE0FF"/><path d="M138 240q15-14 31 0t31 0 31 0 31 0a62 62 0 0 1-124 0z" fill="#8FB2F2" stroke="none"/><circle cx="176" cy="212" r="9" fill="#fff" stroke="none" opacity=".85"/><circle cx="224" cy="226" r="6" fill="#fff" stroke="none" opacity=".85"/></svg></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M108 160c-8-52 30-84 72-72 22-34 78-24 90 16 32 4 40 44 20 56z" fill="#BFEBE3"/><path d="M150 160c-2-34 18-56 44-52" fill="none"/><path d="M92 164h216l-22 166a20 20 0 0 1-20 18H134a20 20 0 0 1-20-18z" fill="#5B8DEF"/><rect x="80" y="150" width="240" height="26" rx="13" fill="#7FA6F5"/><path d="M118 210h164M126 254h148M134 298h132" opacity=".35"/></svg></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="76" y="268" width="248" height="68" rx="16" fill="#CFE0FF"/><rect x="88" y="196" width="224" height="68" rx="16" fill="#BFEBE3"/><rect x="100" y="124" width="200" height="68" rx="16" fill="#9DC1F7"/><path d="M112 268v68M124 196v68M136 124v68" opacity=".35"/><circle cx="318" cy="96" r="12" fill="#CFE0FF" stroke-width="4"/><circle cx="92" cy="104" r="8" fill="#CFE0FF" stroke-width="4"/></svg></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><rect x="150" y="62" width="100" height="40" rx="10" fill="#0F2A5C"/><rect x="164" y="100" width="72" height="26" rx="6" fill="#D3E1F5"/><path d="M116 170q0-46 46-46h76q46 0 46 46v150q0 28-28 28H144q-28 0-28-28z" fill="#8FB2F2"/><rect x="136" y="190" width="128" height="108" rx="18" fill="#EEF5FF"/><path d="M200 208q26 34 0 52q-26-18 0-52z" fill="#8FB2F2"/><circle cx="84" cy="150" r="14" fill="#CFE0FF" stroke-width="4"/><circle cx="322" cy="112" r="10" fill="#CFE0FF" stroke-width="4"/><circle cx="312" cy="300" r="16" fill="#CFE0FF" stroke-width="4"/></svg></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M200 98V76q0-30 30-26"/><path d="M200 98L74 168h252z"/><path d="M142 150l-72 40 26 46 36-18v126h136V218l36 18 26-46-72-40q-22 22-58 22t-58-22z" fill="#BCD1F7"/><path d="M200 172v172" opacity=".35"/><circle cx="200" cy="200" r="4" fill="#0F2A5C"/><circle cx="200" cy="236" r="4" fill="#0F2A5C"/><circle cx="200" cy="272" r="4" fill="#0F2A5C"/></svg></div>
                <div class="item"><svg viewBox="0 0 400 400" fill="none" stroke="#0F2A5C" stroke-width="5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="M70 310c8-62 40-122 102-132h78c58 8 84 66 80 132z" fill="#9DC1F7"/><rect x="60" y="306" width="280" height="28" rx="14" fill="#D3E1F5"/><path d="M160 190v-26q0-30 44-30t44 30v26" stroke-width="12"/><circle cx="276" cy="250" r="16" fill="#EEF5FF"/><path d="M276 250l8-8"/><circle cx="46" cy="276" r="13" fill="#CFE0FF" stroke="none"/><circle cx="30" cy="244" r="9" fill="#CFE0FF" stroke="none"/><circle cx="48" cy="218" r="6" fill="#CFE0FF" stroke="none"/></svg></div>
            </div>
        </div>

        <div class="max-w-3xl mx-auto px-5 text-center -mt-2 sm:mt-2">
            <p class="caps text-[#5B6B8C]">Laundry antar-jemput</p>
            <h1 class="mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.1]">
                Laundry jadi lebih mudah, cepat &amp; terawat.
            </h1>
            <p class="mt-5 text-base sm:text-lg text-[#5B6B8C] leading-relaxed max-w-xl mx-auto">
                Pesan jemput cucian dari rumah, pantau prosesnya secara realtime, dan terima pakaian wangi yang sudah rapi.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                @auth
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn w-full sm:w-auto px-8 py-4 bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] font-bold rounded-full transition">Pesan laundry sekarang</a>
                @else
                    <a href="{{ route('register') }}" class="btn w-full sm:w-auto px-8 py-4 bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] font-bold rounded-full transition">Mulai pesan laundry</a>
                @endauth
                <a href="#katalog" class="btn w-full sm:w-auto px-8 py-4 border border-[#D3E1F5] hover:border-[#0F2A5C] font-bold rounded-full transition">Lihat layanan</a>
            </div>

            <div class="mt-12 grid grid-cols-3 gap-4 max-w-md mx-auto text-center">
                <div><div class="text-2xl font-extrabold">24 Jam</div><div class="text-xs text-[#5B6B8C] mt-1">Layanan online</div></div>
                <div><div class="text-2xl font-extrabold">100%</div><div class="text-xs text-[#5B6B8C] mt-1">Higienis &amp; bersih</div></div>
                <div><div class="text-2xl font-extrabold">QRIS</div><div class="text-xs text-[#5B6B8C] mt-1">by_onest / Tunai</div></div>
            </div>
        </div>
    </section>

    <!-- Keunggulan -->
    <section id="keunggulan" class="py-16 sm:py-20 border-t border-[#D3E1F5]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight max-w-md">Pilihan solusi laundry yang lengkap</h2>
            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-12">
                <div>
                    <h3 class="font-bold text-lg">Pick up &amp; delivery</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Kurir menjemput dan mengantar kembali cucian ke pintu rumah Anda.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Deterjen &amp; pewangi premium</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Pakaian higienis, serat kain tetap awet, dan wangi tahan lama.</p>
                </div>
                <div>
                    <h3 class="font-bold text-lg">Status cucian realtime</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Cek tahap pengerjaan cucian langsung dari akun Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Katalog Layanan -->
    <section id="katalog" class="py-16 sm:py-24 bg-white/60 border-y border-[#D3E1F5]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="max-w-xl mb-12">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Katalog layanan</h2>
                <p class="mt-3 text-[#5B6B8C]">Pilih paket sesuai kebutuhan. Tarif jelas, tanpa biaya tersembunyi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @php
                    $listLayanan = isset($layanans) && $layanans->isNotEmpty() ? $layanans : collect([]);
                @endphp
                @forelse($listLayanan as $layanan)
                    @php
                        $isPickup = str_contains(strtolower($layanan->nama_layanan . $layanan->jenis_layanan), 'antar') || str_contains(strtolower($layanan->nama_layanan . $layanan->jenis_layanan), 'pickup');
                    @endphp
                    <div class="flex flex-col justify-between rounded-3xl p-6 border transition hover:-translate-y-1 hover:shadow-lg {{ $isPickup ? 'bg-[#CFE0FF]/50 border-[#9DC1F7]' : 'bg-[#EEF5FF] border-[#D3E1F5]' }}">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold {{ $isPickup ? 'bg-[#0F2A5C] text-[#EEF5FF]' : 'bg-white text-[#5B6B8C] border border-[#D3E1F5]' }}">
                                {{ $layanan->jenis_layanan }}
                            </span>
                            <h3 class="mt-5 text-xl font-bold">{{ $layanan->nama_layanan }}</h3>
                            <p class="mt-2 text-sm text-[#5B6B8C] line-clamp-2">
                                {{ $layanan->deskripsi ?? 'Pencucian profesional higienis dengan pewangi pilihan.' }}
                            </p>
                            <div class="mt-6">
                                <span class="text-2xl font-extrabold">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</span>
                                <span class="text-sm text-[#5B6B8C]">/ {{ $layanan->satuan }}</span>
                            </div>
                        </div>

                        @auth
                            <a href="{{ route('pelanggan.layanan') }}" class="btn mt-6 block py-3 rounded-full text-center text-sm font-bold bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] transition">Pesan sekarang</a>
                        @else
                            <a href="{{ route('login') }}" class="btn mt-6 block py-3 rounded-full text-center text-sm font-bold bg-[#0F2A5C] hover:bg-[#1B3F85] text-[#EEF5FF] transition">Masuk untuk memesan</a>
                        @endauth
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-[#5B6B8C]">
                        Belum ada paket layanan yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Cara Pesan -->
    <section id="cara-pesan" class="py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Cara pesan laundry</h2>
            <p class="mt-3 text-[#5B6B8C]">Tiga langkah dari ponsel Anda.</p>

            <ol class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <li class="rounded-3xl bg-[#CFE0FF]/60 p-7">
                    <div class="text-5xl font-extralight">1</div>
                    <h3 class="mt-6 font-bold text-lg">Tentukan jadwal &amp; pakaian</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Pilih layanan, isi rincian pakaian, dan tentukan jam penjemputan kurir.</p>
                </li>
                <li class="rounded-3xl bg-[#BFEBE3]/40 p-7">
                    <div class="text-5xl font-extralight">2</div>
                    <h3 class="mt-6 font-bold text-lg">Kurir menjemput cucian</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Kurir datang ke alamat Anda, lalu cucian diproses secara higienis.</p>
                </li>
                <li class="rounded-3xl bg-[#5B8DEF]/35 p-7">
                    <div class="text-5xl font-extralight">3</div>
                    <h3 class="mt-6 font-bold text-lg">Diantar kembali, bersih &amp; rapi</h3>
                    <p class="mt-2 text-sm text-[#5B6B8C] leading-relaxed">Pakaian tiba dalam kondisi bersih, wangi, dan tertata rapi.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- Ulasan Pelanggan -->
    <section id="ulasan" class="py-16 sm:py-24 bg-[#F7FAFF] border-t border-[#D3E1F5]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Ulasan pelanggan</h2>
            <p class="mt-3 text-[#5B6B8C]">Penilaian nyata dari pelanggan setelah menggunakan layanan ArsyClean.</p>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($ulasans ?? collect() as $ulasan)
                    @php
                        $namaPelanggan = $ulasan->pesanan?->user?->nama ?? 'Pelanggan ArsyClean';
                        $rating = max(1, min(5, (int) ($ulasan->rating ?? 5)));
                    @endphp
                    <div class="rounded-3xl bg-white border border-[#D3E1F5] p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="text-amber-400 text-base tracking-wide" aria-label="Rating {{ $rating }} dari 5">
                                    {{ str_repeat('★', $rating) }}<span class="text-[#D3E1F5]">{{ str_repeat('★', 5 - $rating) }}</span>
                                </div>
                                <span class="text-xs font-bold text-[#5B6B8C]">{{ $rating }}/5</span>
                            </div>
                            <p class="mt-4 text-sm text-[#0F2A5C] leading-relaxed">
                                &ldquo;{{ $ulasan->komentar }}&rdquo;
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-[#EEF5FF] flex items-center justify-between text-xs text-[#5B6B8C]">
                            <span class="font-bold text-[#0F2A5C]">{{ $namaPelanggan }}</span>
                            <span>{{ $ulasan->tanggal_ulasan ? \Carbon\Carbon::parse($ulasan->tanggal_ulasan)->format('d M Y') : '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center text-[#5B6B8C]">
                        Belum ada ulasan pelanggan saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-[#0F2A5C] text-[#D3E1F5] py-14">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-white/10">
                <div class="md:col-span-2">
                    <div class="text-2xl font-extrabold text-[#EEF5FF]">ArsyClean<sup class="text-sm font-medium ml-0.5">°</sup></div>
                    <p class="mt-3 text-sm max-w-sm leading-relaxed text-[#D3E1F5]/80">
                        Jasa laundry profesional dengan sistem terintegrasi untuk kebutuhan pakaian harian dan bisnis Anda.
                    </p>
                </div>

                <div class="text-sm space-y-2">
                    <div class="font-bold text-[#EEF5FF] mb-3">Tautan cepat</div>
                    <div><a href="#beranda" class="hover:text-white transition">Beranda</a></div>
                    <div><a href="#katalog" class="hover:text-white transition">Layanan</a></div>
                    <div><a href="{{ route('login') }}" class="hover:text-white transition">Masuk akun</a></div>
                    <div><a href="{{ route('register') }}" class="hover:text-white transition">Daftar akun baru</a></div>
                </div>

                <div class="text-sm space-y-2">
                    <div class="font-bold text-[#EEF5FF] mb-3">Kontak &amp; outlet</div>
                    <div>WhatsApp: 0812-3456-7890</div>
                    <div>Jl. Raya Laundry ArsyClean No. 128</div>
                    <div>Buka 07:00 - 21:00 WIB</div>
                    <div>Bayar: QRIS Manual by_onest &amp; Tunai</div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#D3E1F5]/70">
                <span>&copy; {{ date('Y') }} ArsyClean Laundry. Hak cipta dilindungi.</span>
                <span>Laundry bersih, higienis &amp; terpercaya</span>
            </div>
        </div>
    </footer>

    <script>
    (function () {
        var stage = document.getElementById('ring');
        if (!stage) return;
        var inner = stage.querySelector('.ring-inner');
        var items = Array.prototype.slice.call(stage.querySelectorAll('.item'));
        var N = items.length, STEP = Math.PI * 2 / N;
        var CX = 720, CY = 280, R = 380, DROP = 90, S0 = 0.97, TILT = 9;
        var OMEGA = STEP / 4200; // satu slot tiap 4,2 detik
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var base = 0, fling = 0, auto = 1, v = 0;
        var down = false, drag = false, moved = 0, lastX = 0, lastT = 0, last = performance.now();

        function layout() {
            var p = inner.offsetWidth / 1440;
            for (var i = 0; i < N; i++) {
                var th = base + i * STEP, s = Math.sin(th), k = (1 + Math.cos(th)) / 2;
                var x = CX + R * s, y = CY + (1 - k) * DROP, sc = S0 * (0.72 + 0.28 * k);
                items[i].style.zIndex = Math.round(k * 100) + 1;
                items[i].style.transform = 'translate(' + (x * p) + 'px,' + (y * p) + 'px) scale(' + sc + ') rotate(' + (TILT * s) + 'deg)';
            }
        }

        function frame(t) {
            var dt = Math.min(50, t - last); last = t;
            if (!document.hidden) {
                if (!drag) {
                    if (Math.abs(fling) > 0.0005) { base += fling; fling *= Math.pow(0.92, dt / 16.7); } else { fling = 0; }
                    auto = Math.min(1, auto + dt * 0.0008);
                    if (!reduce) base += OMEGA * dt * auto;
                }
                layout();
            }
            requestAnimationFrame(frame);
        }

        stage.addEventListener('pointerdown', function (e) {
            if (e.button !== 0) return;
            down = true; drag = false; moved = 0; lastX = e.clientX; lastT = e.timeStamp; v = 0; fling = 0;
        });
        window.addEventListener('pointermove', function (e) {
            if (!down) return;
            var p = inner.offsetWidth / 1440;
            var dx = (e.clientX - lastX) / p, dtm = Math.max(1, e.timeStamp - lastT);
            lastX = e.clientX; lastT = e.timeStamp;
            moved += Math.abs(dx);
            if (!drag && moved > 6) { drag = true; stage.classList.add('dragging'); try { stage.setPointerCapture(e.pointerId); } catch (err) {} }
            var dth = dx / R;
            base += dth;
            v = 0.6 * v + 0.4 * (dth * 16.7 / dtm);
        });
        function end() {
            if (!down) return;
            down = false;
            if (drag) { fling = Math.max(-0.12, Math.min(0.12, v)); auto = 0; }
            drag = false; stage.classList.remove('dragging');
        }
        window.addEventListener('pointerup', end);
        window.addEventListener('pointercancel', end);

        layout();
        requestAnimationFrame(frame);
    })();
    </script>
</body>
</html>