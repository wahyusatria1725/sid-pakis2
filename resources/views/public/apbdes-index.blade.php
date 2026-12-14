@extends('layouts.public')

@section('title', 'Transparansi APBDes Desa Pakis - Kec. Tayu, Kab. Pati')

@section('content')
<section class="bg-zinc-950 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Akuntabilitas Keuangan Desa</span>
            <h1 class="font-serif-title text-3xl sm:text-4xl font-bold mt-2">Transparansi APBDes Tahun {{ $tahunAktif }}</h1>
            <p class="text-xs sm:text-sm text-zinc-400 mt-2">Rincian anggaran &amp; realisasi pendapatan serta belanja Pemerintah Desa Pakis bersama pengawasan BPD.</p>
        </div>

        @if($tahunList->count() > 1)
            <form action="{{ route('public.apbdes.index') }}" method="GET" class="flex items-center gap-2">
                <label class="text-xs text-zinc-400">Tahun Anggaran:</label>
                <select name="tahun" onchange="this.form.submit()" class="rounded-full bg-zinc-900 border-zinc-700 text-white text-xs font-bold px-4 py-2">
                    @foreach($tahunList as $th)
                        <option value="{{ $th }}" @selected((int)$th === $tahunAktif)>{{ $th }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <!-- 4 Kartu Ringkasan APBDes -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <div class="text-xs font-semibold text-zinc-500">Target Pendapatan {{ $tahunAktif }}</div>
            <div class="text-2xl font-extrabold text-zinc-900 mt-2">Rp {{ number_format($totalAnggaranPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <div class="text-xs font-semibold text-zinc-500">Realisasi Pendapatan</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-2">Rp {{ number_format($totalRealisasiPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white border border-zinc-200 rounded-2xl p-6 shadow-sm">
            <div class="text-xs font-semibold text-zinc-500">Pagu Belanja Desa</div>
            <div class="text-2xl font-extrabold text-zinc-900 mt-2">Rp {{ number_format($totalAnggaranBelanja, 0, ',', '.') }}</div>
        </div>
        <div class="bg-zinc-900 text-white rounded-2xl p-6 shadow-sm">
            <div class="text-xs font-semibold text-zinc-400">Realisasi Belanja Desa</div>
            <div class="text-2xl font-extrabold text-amber-400 mt-2">Rp {{ number_format($totalRealisasiBelanja, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Grafik Perbandingan Belanja -->
    <div class="bg-white border border-zinc-200 rounded-3xl p-7 shadow-sm">
        <h2 class="font-serif-title text-xl font-bold text-zinc-900 mb-1">Grafik Pagu vs Realisasi Belanja Desa ({{ $tahunAktif }})</h2>
        <p class="text-xs text-zinc-500 mb-6">Perbandingan pagu anggaran dengan serapan realisasi per bidang kegiatan.</p>
        <div class="h-72">
            <canvas id="chartApbdes"></canvas>
        </div>
    </div>

    <!-- Rincian Pendapatan & Belanja -->
    <div class="grid lg:grid-cols-2 gap-8">
        <div class="bg-white border border-zinc-200 rounded-3xl p-7 shadow-sm space-y-5">
            <h3 class="font-serif-title text-xl font-bold text-zinc-900">Rincian Pendapatan Desa</h3>
            <div class="space-y-4">
                @forelse($pendapatan as $item)
                    @php $persen = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                    <div class="border border-zinc-100 bg-zinc-50 rounded-2xl p-4">
                        <div class="flex justify-between items-start gap-3">
                            <div>
                                <div class="font-bold text-sm text-zinc-900">{{ $item->bidang }}</div>
                                @if($item->keterangan)
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $item->keterangan }}</div>
                                @endif
                            </div>
                            <span class="text-xs font-extrabold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full">{{ $persen }}%</span>
                        </div>
                        <div class="w-full bg-zinc-200 h-2 rounded-full mt-3 overflow-hidden">
                            <div class="bg-emerald-600 h-2 rounded-full" style="width: {{ $persen }}%"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-zinc-500 mt-2">
                            <span>Realisasi: <strong>Rp {{ number_format($item->realisasi, 0, ',', '.') }}</strong></span>
                            <span>Target: Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-zinc-500">Belum ada data pendapatan tahun {{ $tahunAktif }}.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-3xl p-7 shadow-sm space-y-5">
            <h3 class="font-serif-title text-xl font-bold text-zinc-900">Rincian Belanja Desa</h3>
            <div class="space-y-4">
                @forelse($belanja as $item)
                    @php $persen = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                    <div class="border border-zinc-100 bg-zinc-50 rounded-2xl p-4">
                        <div class="flex justify-between items-start gap-3">
                            <div>
                                <div class="font-bold text-sm text-zinc-900">{{ $item->bidang }}</div>
                                @if($item->keterangan)
                                    <div class="text-xs text-zinc-500 mt-0.5">{{ $item->keterangan }}</div>
                                @endif
                            </div>
                            <span class="text-xs font-extrabold text-red-700 bg-red-100 px-2.5 py-0.5 rounded-full">{{ $persen }}%</span>
                        </div>
                        <div class="w-full bg-zinc-200 h-2 rounded-full mt-3 overflow-hidden">
                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ $persen }}%"></div>
                        </div>
                        <div class="flex justify-between text-[11px] text-zinc-500 mt-2">
                            <span>Realisasi: <strong>Rp {{ number_format($item->realisasi, 0, ',', '.') }}</strong></span>
                            <span>Pagu: Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-zinc-500">Belum ada data belanja tahun {{ $tahunAktif }}.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

<script>
    new Chart(document.getElementById('chartApbdes'), {
        type: 'bar',
        data: {
            labels: @json($belanja->pluck('bidang')),
            datasets: [
                {
                    label: 'Pagu Anggaran (Rp)',
                    data: @json($belanja->pluck('anggaran')),
                    backgroundColor: '#27272a',
                    borderRadius: 6
                },
                {
                    label: 'Realisasi (Rp)',
                    data: @json($belanja->pluck('realisasi')),
                    backgroundColor: '#dc2626',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection
