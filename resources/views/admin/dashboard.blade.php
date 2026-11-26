@extends('layouts.app')

@section('title', 'Dashboard Operasional Admin - ArsyClean')
@section('page_title', 'Dashboard operasional')

@section('content')
@php
    // Semua angka dihitung dari variabel yang sudah dikirim controller (tanpa query baru)
    $totalMasuk   = $pesananMasuk->count();
    $totalProses  = $pesananDiproses->count();
    $bayarPending = $pembayarans->where('status_pembayaran', 'Pending')->count();
    $stokMenipis  = $stoks->filter(fn ($s) => $s->status !== 'Aman');

    // Diagram 1: jumlah pesanan per tahap pengerjaan
    $daftarTahap = ['Menunggu Antrean', 'Pencucian', 'Pengeringan', 'Setrika', 'Siap Diambil', 'Siap Dikirim', 'Dalam Pengiriman', 'Selesai'];
    $perTahap = $pesananDiproses->groupBy(fn ($p) => $p->status_laundry ?? 'Menunggu Antrean')->map->count();

    // Diagram 2: status pembayaran
    $bayarLunas  = $pembayarans->where('status_pembayaran', 'Lunas')->count();
    $bayarLain   = $pembayarans->count() - $bayarLunas - $bayarPending;
    $kolomBayar  = [
        ['label' => 'Lunas',   'jumlah' => $bayarLunas,  'warna' => 'bg-emerald-500'],
        ['label' => 'Pending', 'jumlah' => $bayarPending, 'warna' => 'bg-amber-400'],
        ['label' => 'Lainnya', 'jumlah' => $bayarLain,   'warna' => 'bg-rose-400'],
    ];
    $maksBayar = max(1, collect($kolomBayar)->max('jumlah'));

    // Diagram 3: metode pembayaran
    $perMetode  = $pembayarans->groupBy(fn ($b) => $b->metode_pembayaran ?: 'Lainnya')->map->count();
    $totalBayar = max(1, $pembayarans->count());
    $warnaMetode = ['bg-[#2F5FD0]', 'bg-[#5B8DEF]', 'bg-[#9DC1F7]', 'bg-[#BFEBE3]'];
@endphp

<div class="space-y-6 text-base">

    {{-- JUDUL --}}
    <div>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0F2A5C]">Dashboard operasional</h1>
        <p class="text-base text-[#5B6B8C] mt-1">Ringkasan pesanan, pengerjaan, pembayaran, dan stok.</p>
    </div>

    {{-- ================= KARTU ANGKA ================= --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.pesanan_masuk') }}" class="bg-white rounded-3xl border border-[#D3E1F5] p-6 hover:shadow-md transition">
            <div class="text-sm font-bold text-[#5B6B8C]">Pesanan masuk</div>
            <div class="text-5xl font-extrabold text-[#0F2A5C] mt-2">{{ $totalMasuk }}</div>
        </a>
        <a href="{{ route('admin.pengerjaan') }}" class="bg-white rounded-3xl border border-[#D3E1F5] p-6 hover:shadow-md transition">
            <div class="text-sm font-bold text-[#5B6B8C]">Dalam proses</div>
            <div class="text-5xl font-extrabold text-[#0F2A5C] mt-2">{{ $totalProses }}</div>
        </a>
        <a href="{{ route('admin.pembayaran') }}" class="bg-white rounded-3xl border border-[#D3E1F5] p-6 hover:shadow-md transition">
            <div class="text-sm font-bold text-[#5B6B8C]">Bayar pending</div>
            <div class="text-5xl font-extrabold text-[#0F2A5C] mt-2">{{ $bayarPending }}</div>
        </a>
        <a href="{{ route('admin.stok') }}" class="bg-white rounded-3xl border-2 {{ $stokMenipis->count() > 0 ? 'border-amber-300' : 'border-[#D3E1F5]' }} p-6 hover:shadow-md transition">
            <div class="text-sm font-bold {{ $stokMenipis->count() > 0 ? 'text-amber-800' : 'text-[#5B6B8C]' }}">Stok menipis</div>
            <div class="text-5xl font-extrabold text-[#0F2A5C] mt-2">{{ $stokMenipis->count() }}</div>
        </a>
    </div>

    {{-- ================= PERLU TINDAKAN: PESANAN MASUK ================= --}}
    <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
        <div class="flex items-center justify-between gap-3 mb-2">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Perlu tindakan</h2>
                <p class="text-sm text-[#5B6B8C]">Pesanan baru yang menunggu konfirmasi.</p>
            </div>
            <a href="{{ route('admin.pesanan_masuk') }}" class="text-sm font-bold text-[#2F5FD0] hover:underline shrink-0">
                Lihat semua {{ $totalMasuk }} &rarr;
            </a>
        </div>

        <div class="divide-y divide-[#D3E1F5]">
            @forelse($pesananMasuk->take(3) as $p)
                <div class="py-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="font-mono text-lg font-extrabold text-[#0F2A5C]">#{{ $p->kode_pesanan }}</span>
                            <span class="px-3 py-1 rounded-full text-sm font-bold bg-amber-100 text-amber-900 border border-amber-300">{{ $p->status_pesanan }}</span>
                            <span class="text-sm text-[#5B6B8C]">{{ $p->tanggal_pesanan ? $p->tanggal_pesanan->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="text-base font-bold text-slate-800">
                            {{ $p->user->nama ?? 'Pelanggan' }}
                            <span class="text-[#5B6B8C] font-medium">&bull; {{ $p->user->no_hp ?? '-' }}</span>
                        </div>
                        <div class="text-sm text-[#5B6B8C]">
                            {{ $p->layanan->first()->nama_layanan ?? '-' }}
                            @if($p->layanan->first())
                                ({{ $p->layanan->first()->pivot->jumlah }} {{ $p->layanan->first()->satuan }})
                            @endif
                            &bull; <b class="text-[#0F2A5C]">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</b>
                            &bull; {{ $p->metode_pembayaran }}
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <form action="{{ route('admin.pesanan.konfirmasi', $p->id_pesanan) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-7 py-3 bg-[#0F2A5C] hover:bg-[#1B3F85] active:scale-95 text-white rounded-full font-bold text-sm transition">
                                Terima
                            </button>
                        </form>

                        <button type="button"
                                onclick="openTolakModal('{{ $p->id_pesanan }}', '{{ $p->kode_pesanan }}')"
                                class="px-7 py-3 bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 rounded-full font-bold text-sm transition">
                            Tolak
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-base font-semibold text-[#5B6B8C]">
                    Tidak ada pesanan masuk yang menunggu konfirmasi.
                </div>
            @endforelse
        </div>
    </div>

    {{-- ================= DIAGRAM 1 + DIAGRAM 2 ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- DIAGRAM 1: STATUS CUCIAN (batang mendatar) --}}
        <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Status cucian saat ini</h2>
            <p class="text-sm text-[#5B6B8C] mb-6">Total {{ $totalProses }} pesanan dalam proses.</p>

            <div class="space-y-5">
                @foreach($daftarTahap as $tahap)
                    @php
                        $jumlah = $perTahap[$tahap] ?? 0;
                        $persen = $totalProses > 0 ? round($jumlah / $totalProses * 100) : 0;
                        $warnaBar = $tahap === 'Menunggu Antrean' ? 'bg-amber-400' : (in_array($tahap, ['Siap Diambil', 'Siap Dikirim', 'Dalam Pengiriman', 'Selesai']) ? 'bg-emerald-500' : 'bg-[#2F5FD0]');
                    @endphp
                    <div>
                        <div class="flex justify-between text-base mb-1.5">
                            <span class="font-semibold text-slate-700">{{ $tahap }}</span>
                            <span class="font-extrabold text-[#0F2A5C] text-lg">{{ $jumlah }}</span>
                        </div>
                        <div class="h-3.5 rounded-full bg-[#EEF5FF]">
                            <div class="h-3.5 rounded-full {{ $warnaBar }}" style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- DIAGRAM 2: STATUS PEMBAYARAN (batang tegak) --}}
        <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Status pembayaran</h2>
            <p class="text-sm text-[#5B6B8C] mb-6">Total {{ $pembayarans->count() }} transaksi.</p>

            <div class="flex items-end justify-around gap-6 h-56 border-b-2 border-[#D3E1F5] px-2">
                @foreach($kolomBayar as $kol)
                    @php $tinggi = $kol['jumlah'] > 0 ? max(8, round($kol['jumlah'] / $maksBayar * 100)) : 2; @endphp
                    <div class="flex-1 max-w-[110px] h-full flex flex-col items-center justify-end">
                        <span class="text-3xl font-extrabold text-[#0F2A5C] mb-2">{{ $kol['jumlah'] }}</span>
                        <div class="w-full rounded-t-xl {{ $kol['warna'] }}" style="height: {{ $tinggi * 0.75 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-around gap-6 mt-3 px-2">
                @foreach($kolomBayar as $kol)
                    <div class="flex-1 max-w-[110px] text-center text-base font-bold text-slate-700">{{ $kol['label'] }}</div>
                @endforeach
            </div>

            <a href="{{ route('admin.pembayaran') }}" class="inline-block mt-6 text-sm font-bold text-[#2F5FD0] hover:underline">
                Buka verifikasi pembayaran &rarr;
            </a>
        </div>
    </div>

    {{-- ================= DIAGRAM 3 + SEDANG DIKERJAKAN ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- DIAGRAM 3: METODE PEMBAYARAN (batang bertumpuk) --}}
        <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
            <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Metode pembayaran</h2>
            <p class="text-sm text-[#5B6B8C] mb-6">Perbandingan metode yang dipakai pelanggan.</p>

            @if($pembayarans->count() > 0)
                <div class="flex h-10 rounded-full overflow-hidden bg-[#EEF5FF]">
                    @foreach($perMetode as $metode => $jml)
                        <div class="{{ $warnaMetode[$loop->index % count($warnaMetode)] }}" style="width: {{ round($jml / $totalBayar * 100) }}%"></div>
                    @endforeach
                </div>

                <div class="mt-6 space-y-3">
                    @foreach($perMetode as $metode => $jml)
                        <div class="flex items-center justify-between text-base">
                            <span class="flex items-center gap-3 font-semibold text-slate-700">
                                <span class="w-4 h-4 rounded-full {{ $warnaMetode[$loop->index % count($warnaMetode)] }}"></span>
                                {{ $metode }}
                            </span>
                            <span class="font-extrabold text-[#0F2A5C] text-lg">{{ $jml }} <span class="text-sm font-semibold text-[#5B6B8C]">({{ round($jml / $totalBayar * 100) }}%)</span></span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-base font-semibold text-[#5B6B8C]">Belum ada transaksi pembayaran.</div>
            @endif
        </div>

        {{-- RINGKASAN PENGERJAAN --}}
        <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
            <div class="flex items-center justify-between gap-3 mb-2">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Sedang dikerjakan</h2>
                    <p class="text-sm text-[#5B6B8C]">4 pesanan teratas.</p>
                </div>
                <a href="{{ route('admin.pengerjaan') }}" class="text-sm font-bold text-[#2F5FD0] hover:underline shrink-0">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="divide-y divide-[#D3E1F5]">
                @forelse($pesananDiproses->take(4) as $p)
                    @php
                        $statusLaundry = $p->status_laundry ?? 'Menunggu Antrean';
                        $badgeWarna = match ($statusLaundry) {
                            'Menunggu Antrean' => 'bg-amber-100 text-amber-900 border border-amber-300',
                            'Pencucian'        => 'bg-yellow-100 text-yellow-900 border border-yellow-300',
                            'Pengeringan'      => 'bg-sky-100 text-sky-900 border border-sky-300',
                            'Setrika'          => 'bg-rose-100 text-rose-900 border border-rose-300',
                            'Siap Diambil'     => 'bg-purple-100 text-purple-900 border border-purple-300',
                            'Siap Dikirim'     => 'bg-orange-100 text-orange-900 border border-orange-300',
                            'Dalam Pengiriman' => 'bg-blue-600 text-white border border-blue-700',
                            'Selesai'          => 'bg-emerald-600 text-white border border-emerald-700',
                            default            => 'bg-slate-100 text-slate-800 border border-slate-300',
                        };
                    @endphp
                    <div class="py-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-mono text-base font-extrabold text-[#0F2A5C]">#{{ $p->kode_pesanan }}</div>
                            <div class="text-sm text-[#5B6B8C] truncate">{{ $p->user->nama ?? 'Pelanggan' }}</div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-full text-sm font-bold shrink-0 {{ $badgeWarna }}">{{ $statusLaundry }}</span>
                    </div>
                @empty
                    <div class="py-10 text-center text-base font-semibold text-[#5B6B8C]">
                        Tidak ada pesanan yang sedang dikerjakan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ================= STOK MENIPIS ================= --}}
    <div class="bg-white rounded-3xl border border-[#D3E1F5] p-6 sm:p-7">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#0F2A5C]">Stok menipis</h2>
                <p class="text-sm text-[#5B6B8C]">Bahan baku yang perlu segera diisi ulang.</p>
            </div>
            <a href="{{ route('admin.stok') }}" class="text-sm font-bold text-[#2F5FD0] hover:underline shrink-0">
                Kelola stok &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($stokMenipis->take(6) as $stk)
                @php
                    $persenStok = $stk->batas_minimum > 0 ? min(100, round($stk->jumlah / $stk->batas_minimum * 100)) : 0;
                @endphp
                <div class="p-5 rounded-2xl bg-[#EEF5FF] border border-[#D3E1F5]">
                    <div class="flex justify-between items-start gap-2 mb-3">
                        <div class="font-extrabold text-lg text-[#0F2A5C]">{{ $stk->nama_barang }}</div>
                        <span class="px-3 py-1 rounded-full text-sm font-bold {{ $stk->status === 'Menipis' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-red-100 text-red-900 border border-red-300' }}">{{ $stk->status }}</span>
                    </div>
                    <div class="text-base text-[#5B6B8C] mb-3">
                        Tersisa <b class="text-[#0F2A5C]">{{ $stk->jumlah }} {{ $stk->satuan }}</b> dari minimum {{ $stk->batas_minimum }} {{ $stk->satuan }}
                    </div>
                    <div class="h-3 rounded-full bg-white">
                        <div class="h-3 rounded-full bg-amber-400" style="width: {{ $persenStok }}%"></div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-base font-semibold text-[#5B6B8C]">
                    Semua stok bahan baku masih aman.
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- MODAL TOLAK PESANAN --}}
<div id="modalTolak" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl space-y-4 border border-[#D3E1F5]">
        <div class="flex items-center justify-between pb-3 border-b border-[#D3E1F5]">
            <h3 class="text-xl font-extrabold text-[#0F2A5C]">Tolak Pesanan #<span id="tolakKodePesanan"></span></h3>
            <button type="button" onclick="closeTolakModal()" class="w-9 h-9 rounded-full bg-[#EEF5FF] hover:bg-[#D3E1F5] text-slate-600 font-black text-base">✕</button>
        </div>
        <form id="formTolak" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-base font-bold text-slate-800 mb-2">
                    Alasan Penolakan <span class="text-red-500 font-bold">*</span>
                </label>
                <textarea name="alasan"
                          rows="3"
                          required
                          placeholder="Contoh: Alamat di luar jangkauan kurir atau antrean cucian penuh..."
                          class="w-full px-4 py-3 bg-[#F6FAFF] border border-[#D3E1F5] rounded-2xl text-base font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeTolakModal()" class="px-6 py-3 rounded-full bg-[#EEF5FF] text-slate-700 font-bold text-sm">
                    Batal
                </button>
                <button type="submit" class="px-6 py-3 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm">
                    Konfirmasi Tolak
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openTolakModal(id, kode) {
        document.getElementById('tolakKodePesanan').textContent = kode;
        document.getElementById('formTolak').action = '{{ url("/admin/pesanan") }}/' + id + '/tolak';
        document.getElementById('modalTolak').classList.remove('hidden');
    }
    function closeTolakModal() {
        document.getElementById('modalTolak').classList.add('hidden');
    }
</script>
@endpush

@endsection