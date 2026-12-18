@extends('layouts.backend.main')

@section('title', 'Dashboard')

@section('konten')
<main class="admin-page">
    <div class="page-heading">
        <div>
            <h1>Ringkasan Dashboard</h1>
            <p>Kelola konten dan data jurusan RPL/PPLG dari satu tempat.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['Project', $stats['projects'], 'fa-laptop-code', 'admin.project.index'],
                ['Galeri', $stats['galleries'], 'fa-images', 'admin.galeri.index'],
                ['Berita', $stats['news'], 'fa-newspaper', 'berita.index'],
                ['Guru', $stats['teachers'], 'fa-chalkboard-teacher', 'guru.index'],
                ['Siswa', $stats['students'], 'fa-user-graduate', 'siswa.index'],
                ['Buku', $stats['books'], 'fa-book', 'buku.index'],
            ];
        @endphp
        @foreach ($cards as $card)
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route($card[3]) }}" class="stat-card d-block text-decoration-none h-100">
                    <span class="stat-icon"><i class="fas {{ $card[2] }}"></i></span>
                    <h3>{{ number_format($card[1]) }}</h3>
                    <p>{{ $card[0] }}</p>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2>Statistik Konten</h2>
                    <small class="text-muted">6 bulan terakhir</small>
                </div>
                <div class="p-3">
                    <canvas id="contentChart" height="125"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2>Ringkasan Akademik</h2>
                </div>
                <div class="p-3">
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span><i class="fas fa-chalkboard-teacher text-warning me-2"></i>Guru</span>
                        <strong>{{ number_format($stats['teachers']) }}</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <span><i class="fas fa-user-graduate text-warning me-2"></i>Siswa</span>
                        <strong>{{ number_format($stats['students']) }}</strong>
                    </div>
                    <div class="d-flex align-items-center justify-content-between py-2">
                        <span><i class="fas fa-book text-warning me-2"></i>Buku</span>
                        <strong>{{ number_format($stats['books']) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Project Terbaru</h2>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-admin">
                        <thead><tr><th>Project</th><th>Kategori</th><th>Tanggal</th></tr></thead>
                        <tbody>
                        @forelse ($latestProjects as $project)
                            <tr>
                                <td><strong>{{ $project->judul }}</strong></td>
                                <td>{{ $project->kategori ?: '-' }}</td>
                                <td>{{ $project->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="empty-state"><i class="fas fa-folder-open"></i>Belum ada project</div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Berita Terbaru</h2>
                    <a href="{{ route('berita.index') }}" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
                </div>
                <div class="p-3">
                    @forelse ($latestNews as $news)
                        <a href="{{ route('berita.show', $news->slug) }}" class="d-flex align-items-center gap-3 py-2 text-decoration-none text-dark border-bottom">
                            <span class="stat-icon flex-shrink-0"><i class="fas fa-newspaper"></i></span>
                            <span>
                                <strong class="d-block">{{ Str::limit($news->judul_berita, 48) }}</strong>
                                <small class="text-muted">{{ $news->created_at?->format('d M Y') }}</small>
                            </span>
                        </a>
                    @empty
                        <div class="empty-state"><i class="fas fa-newspaper"></i>Belum ada berita</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('contentChart');
    if (!canvas || typeof Chart === 'undefined') return;
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: @json($chartData->pluck('label')),
            datasets: [
                { label: 'Project', data: @json($chartData->pluck('projects')), borderColor: '#f57c00', backgroundColor: 'rgba(245,124,0,.10)', tension: .35, fill: true },
                { label: 'Berita', data: @json($chartData->pluck('news')), borderColor: '#17243a', backgroundColor: 'transparent', tension: .35 },
                { label: 'Galeri', data: @json($chartData->pluck('galleries')), borderColor: '#7c8da6', backgroundColor: 'transparent', tension: .35 }
            ]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
        }
    });
});
</script>
@endsection