@extends('layouts.admin')

@section('title', 'Dashboard Admin — ' . ($setting->nama_desa ?? 'Bumdes Desa Marindal'))
@section('active', 'dashboard')

@section('topbar')
<header class="admin-topbar">
    <div class="actions flex items-center justify-between w-full">
        <span class="font-bold text-gray-700">Panel Administrasi {{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}</span>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-user-shield text-emerald-700"></i>
                <strong class="text-sm text-gray-800">{{ auth()->user()?->name ?? 'Admin Desa' }}</strong>
            </div>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="w-full space-y-8">
    <!-- Header Ringkasan -->
    <div class="section-header flex items-end justify-between gap-6 pb-2 border-b border-slate-200/60 max-[640px]:block">
        <div>
            <div class="kicker">Ringkasan</div>
            <h1 class="text-2xl font-extrabold" style="color:var(--ink)">Selamat datang, {{ auth()->user()?->name ?? 'Admin Desa' }}</h1>
            <p class="mt-1.5 text-sm" style="color:var(--muted)">Berikut statistik pengunjung dan perkembangan konten {{ $setting->nama_desa ?? 'Bumdes Desa Marindal' }}.</p>
        </div>
        @if (!auth()->user()?->isSuperAdmin())
        <div class="flex items-center gap-3 max-[640px]:mt-4">
            <a class="btn flex items-center gap-2" href="{{ route('admin.umkm.create') }}"><i class="fa-solid fa-plus"></i> Tambah UMKM</a>
            <a class="btn ghost flex items-center gap-2" href="{{ route('admin.bumdes-products.create') }}"><i class="fa-solid fa-plus"></i> Tambah Produk</a>
        </div>
        @endif
    </div>

    {{-- STATISTIC WIDGET CARDS --}}
    <div class="grid grid-cols-1 min-[641px]:grid-cols-2 min-[961px]:grid-cols-4 gap-6">
        <div class="card widget p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <span class="meta text-xs uppercase tracking-wider text-[var(--muted)] font-bold">Total UMKM</span>
            <strong class="block text-3xl font-extrabold text-[var(--primary)] mt-2">{{ number_format($totalUmkm, 0, ',', '.') }}</strong>
            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 mt-3">Terdaftar</span>
        </div>
        <div class="card widget p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <span class="meta text-xs uppercase tracking-wider text-[var(--muted)] font-bold">Total Produk</span>
            <strong class="block text-3xl font-extrabold text-[var(--primary)] mt-2">{{ number_format($totalProduk, 0, ',', '.') }}</strong>
            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 mt-3">Katalog Aktif</span>
        </div>
        <div class="card widget p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <span class="meta text-xs uppercase tracking-wider text-[var(--muted)] font-bold">Total Berita</span>
            <strong class="block text-3xl font-extrabold text-[var(--primary)] mt-2">{{ number_format($totalBerita, 0, ',', '.') }}</strong>
            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 mt-3">Berita Bumdesa</span>
        </div>
        <div class="card widget p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <span class="meta text-xs uppercase tracking-wider text-[var(--muted)] font-bold">Berita Bumdesa</span>
            <strong class="block text-3xl font-extrabold text-[var(--primary)] mt-2">{{ number_format($totalBerita, 0, ',', '.') }}</strong>
            <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 mt-3">Publik</span>
        </div>
    </div>

    {{-- CHART JS VISITOR ANALYTICS SECTION --}}
    <div>
        <div class="card card-body p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <div class="section-header mb-4 flex items-center justify-between gap-6 flex-wrap">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-emerald-600"></i>
                        Grafik Pengunjung Website
                    </h3>
                    <p class="text-sm text-gray-500 mt-0.5">Statistik lalu lintas 30 hari terakhir — Total: <strong>{{ number_format($totalBulanIni, 0, ',', '.') }}</strong> kunjungan halaman publik</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="badge {{ $persentasePertumbuhan >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} text-xs px-3 py-1 rounded-full font-bold">
                        {{ $persentasePertumbuhan >= 0 ? '+' : '' }}{{ $persentasePertumbuhan }}% dibanding bulan lalu
                    </span>
                </div>
            </div>

            <div class="w-full h-[340px] relative mt-6">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>
    </div>

    {{-- RECENT TABLES GRID --}}
    <div class="grid grid-cols-1 min-[961px]:grid-cols-2 gap-8">
        <!-- Recent UMKM -->
        <div class="card card-body p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <div class="flex items-center justify-between gap-4 mb-5 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-base text-[var(--ink)]"><i class="fa-solid fa-store me-1.5 text-[var(--primary)]"></i> UMKM Terbaru</h3>
                    <p class="text-xs text-[var(--muted)] mt-0.5">Usaha lokal yang baru terdaftar</p>
                </div>
                @if (!auth()->user()?->isSuperAdmin())
                <a class="btn ghost !py-1 !px-2.5 !text-xs" href="{{ route('admin.umkm.index') }}">Lihat semua</a>
                @endif
            </div>
            <div class="table-wrap overflow-auto">
                <table class="table w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b" style="border-color:var(--line)">
                            <th class="py-2.5 px-3 text-xs uppercase" style="color:var(--muted)">Nama Usaha</th>
                            <th class="py-2.5 px-3 text-xs uppercase" style="color:var(--muted)">Kategori</th>
                            <th class="py-2.5 px-3 text-xs uppercase" style="color:var(--muted)">Pemilik</th>
                            <th class="py-2.5 px-3 text-xs uppercase text-right" style="color:var(--muted)">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color:var(--line)">
                        @forelse ($latestUmkms as $u)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3 px-3 font-bold text-sm">
                                    @if (!auth()->user()?->isSuperAdmin())
                                        <a href="{{ route('admin.umkm.show', $u) }}" class="text-[var(--primary)] hover:underline">{{ $u->nama }}</a>
                                    @else
                                        <span class="text-[var(--ink)]">{{ $u->nama }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-xs text-[var(--muted)]">{{ $u->kategori ?: '-' }}</td>
                                <td class="py-3 px-3 text-xs text-[var(--muted)]">{{ $u->pemilik ?: '-' }}</td>
                                <td class="py-3 px-3 text-right">
                                    <span class="inline-flex items-center text-[11px] font-bold px-2 py-0.5 rounded-full {{ $u->status === 'Aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $u->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-xs text-[var(--muted)]">Belum ada UMKM ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Agendas -->
        <div class="card card-body p-6 rounded-2xl bg-white border border-[var(--line)] shadow-sm">
            <div class="flex items-center justify-between gap-4 mb-5 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-extrabold text-base text-[var(--ink)]"><i class="fa-solid fa-calendar-days me-1.5 text-[var(--primary)]"></i> Agenda Terbaru</h3>
                    <p class="text-xs text-[var(--muted)] mt-0.5">Jadwal kegiatan terbaru</p>
                </div>
                @if (!auth()->user()?->isSuperAdmin())
                <a class="btn ghost !py-1 !px-2.5 !text-xs" href="{{ route('admin.agenda.index') }}">Lihat semua</a>
                @endif
            </div>
            <div class="table-wrap overflow-auto">
                <table class="table w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b" style="border-color:var(--line)">
                            <th class="py-2.5 px-3 text-xs uppercase" style="color:var(--muted)">Judul Agenda</th>
                            <th class="py-2.5 px-3 text-xs uppercase" style="color:var(--muted)">Kategori</th>
                            <th class="py-2.5 px-3 text-xs uppercase text-right" style="color:var(--muted)">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="divide-color:var(--line)">
                        @forelse ($latestAgendas as $a)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-3 px-3 font-bold text-sm text-[var(--ink)]">{{ $a->judul }}</td>
                                <td class="py-3 px-3 text-xs text-[var(--muted)]">{{ $a->kategori ?: '-' }}</td>
                                <td class="py-3 px-3 text-right">
                                    <span class="inline-flex items-center text-[11px] font-bold px-2 py-0.5 rounded-full {{ $a->status === 'Akan Datang' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $a->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-6 text-xs text-[var(--muted)]">Belum ada agenda ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- CDN Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('visitorChart');
            if (!ctx) return;

            const labels = {!! json_encode($chartLabels) !!};
            const visitorsData = {!! json_encode($chartVisitors) !!};

            // Canvas gradient background
            const chartCtx = ctx.getContext('2d');
            const gradientPrimary = chartCtx.createLinearGradient(0, 0, 0, 320);
            gradientPrimary.addColorStop(0, 'rgba(35, 107, 56, 0.32)');
            gradientPrimary.addColorStop(1, 'rgba(35, 107, 56, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pengunjung Unik',
                        data: visitorsData,
                        borderColor: '#236b38', // Website primary green
                        backgroundColor: gradientPrimary,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#236b38',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                font: {
                                    family: "'Outfit', 'Inter', sans-serif",
                                    size: 12,
                                    weight: '600'
                                },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1f2d1f',
                            titleFont: {
                                family: "'Outfit', 'Inter', sans-serif",
                                size: 13,
                                weight: 'bold'
                            },
                            bodyFont: {
                                family: "'Outfit', 'Inter', sans-serif",
                                size: 12
                            },
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: true
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    family: "'Outfit', 'Inter', sans-serif",
                                    size: 11
                                },
                                color: '#64748b'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(35, 107, 56, 0.08)'
                            },
                            ticks: {
                                font: {
                                    family: "'Outfit', 'Inter', sans-serif",
                                    size: 11
                                },
                                color: '#64748b',
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
