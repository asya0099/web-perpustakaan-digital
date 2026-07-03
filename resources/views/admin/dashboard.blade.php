@extends('layouts.admin')

@section('styles')
<style>
    /* ===== DASHBOARD ===== */
    .page-header {
        margin-bottom: 28px;
    }

    .page-header h1 {
        font-size: 22px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 4px;
    }

    .page-header p {
        font-size: 13px;
        color: #94a3b8;
    }

    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        padding: 20px 22px;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        gap: 14px;
        transition: box-shadow 0.2s, transform 0.2s;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 14px 14px 0 0;
    }

    .stat-card.indigo::before  { background: #4f46e5; }
    .stat-card.green::before   { background: #059669; }
    .stat-card.orange::before  { background: #ea580c; }
    .stat-card.pink::before    { background: #c95b91; }

    .stat-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
        transform: translateY(-2px);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .stat-label {
        font-size: 12px;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: #1a202c;
        line-height: 1;
    }

    /* ===== DASHBOARD LAYOUT ===== */
    .dashboard-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .panel {
        background: white;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        padding: 22px 24px;
    }

    .panel-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a202c;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #f8fafc;
    }

    .panel-title i {
        color: #c95b91;
    }

    /* ===== CHART ===== */
    .chart-wrap {
        position: relative;
        height: 270px;
        width: 100%;
    }

    /* ===== ACTIVITY ===== */
    .activity-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 12px 0;
        border-bottom: 1px solid #f8fafc;
    }

    .activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .activity-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fdf2f8, #fff0f5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c95b91;
        font-size: 14px;
        flex-shrink: 0;
        border: 1px solid #f0e0e8;
    }

    .activity-body {
        flex: 1;
        min-width: 0;
    }

    .activity-text {
        font-size: 13px;
        color: #4a5568;
        line-height: 1.5;
        margin-bottom: 3px;
    }

    .activity-text strong {
        color: #1a202c;
    }

    .activity-text em {
        color: #c95b91;
        font-style: normal;
        font-weight: 500;
    }

    .activity-time {
        font-size: 11px;
        color: #cbd5e0;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .activity-empty {
        text-align: center;
        padding: 40px 0;
        color: #cbd5e0;
    }

    .activity-empty i {
        font-size: 28px;
        margin-bottom: 10px;
        display: block;
    }

    .activity-empty span {
        font-size: 13px;
        font-style: italic;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1200px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .dashboard-layout { grid-template-columns: 1fr; }
    }

    @media (max-width: 576px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang kembali di panel administrasi Digital Library.</p>
</div>

{{-- STATS --}}
<div class="stats-grid">
    <div class="stat-card indigo">
        <div class="stat-top">
            <div class="stat-label">Total Buku</div>
            <div class="stat-icon" style="background:#eef2ff; color:#4f46e5;">
                <i class="fas fa-book"></i>
            </div>
        </div>
        <div class="stat-number">{{ $totalBooks ?? 0 }}</div>
    </div>

    <div class="stat-card green">
        <div class="stat-top">
            <div class="stat-label">Total User</div>
            <div class="stat-icon" style="background:#ecfdf5; color:#059669;">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="stat-number">{{ $totalUsers ?? 0 }}</div>
    </div>

    <div class="stat-card orange">
        <div class="stat-top">
            <div class="stat-label">Total Kategori</div>
            <div class="stat-icon" style="background:#fff7ed; color:#ea580c;">
                <i class="fas fa-tags"></i>
            </div>
        </div>
        <div class="stat-number">{{ $totalCategories ?? 0 }}</div>
    </div>

    <div class="stat-card pink">
        <div class="stat-top">
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-icon" style="background:#fdf2f8; color:#c95b91;">
                <i class="fas fa-exchange-alt"></i>
            </div>
        </div>
        <div class="stat-number">{{ $totalBorrowings ?? 0 }}</div>
    </div>
</div>

{{-- MAIN LAYOUT --}}
<div class="dashboard-layout">

    {{-- GRAFIK --}}
    <div class="panel">
        <div class="panel-title">
            <i class="fas fa-chart-line"></i>
            Jumlah Peminjaman Per Bulan
        </div>
        <div class="chart-wrap">
            <canvas id="chartPeminjaman"></canvas>
        </div>
    </div>

    {{-- AKTIVITAS --}}
    <div class="panel">
        <div class="panel-title">
            <i class="fas fa-history"></i>
            Aktivitas Terbaru
        </div>
        <ul class="activity-list">
            @forelse($recentActivities ?? [] as $activity)
            <li class="activity-item">
                <div class="activity-avatar" style="
                    background: {{ $activity->status == 'returned' ? '#ecfdf5' : ($activity->status == 'approved' ? '#eff6ff' : '#fdf2f8') }};
                    color: {{ $activity->status == 'returned' ? '#059669' : ($activity->status == 'approved' ? '#2563eb' : '#c95b91') }};
                ">
                    <i class="fas {{ $activity->status == 'returned' ? 'fa-undo' : ($activity->status == 'approved' ? 'fa-check' : 'fa-book') }}"></i>
                </div>
                <div class="activity-body">
                    <p class="activity-text">
                        <strong>{{ $activity->user->name ?? '-' }}</strong>
                        @if($activity->status == 'returned')
                            mengembalikan buku
                        @elseif($activity->status == 'approved')
                            disetujui meminjam
                        @else
                            mengajukan pinjam
                        @endif
                        <em>{{ $activity->book->title ?? '-' }}</em>
                    </p>
                    <span class="activity-time">
                        <i class="fas fa-clock"></i>
                        {{ $activity->updated_at->diffForHumans() }}
                    </span>
                </div>
            </li>
            @empty
            <li class="activity-empty">
                <i class="fas fa-inbox"></i>
                <span>Belum ada aktivitas peminjaman.</span>
            </li>
            @endforelse
        </ul>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('chartPeminjaman').getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 270);
        gradient.addColorStop(0, 'rgba(201, 91, 145, 0.2)');
        gradient.addColorStop(1, 'rgba(201, 91, 145, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Peminjaman',
                    data: @json($monthlyData ?? array_fill(0, 12, 0)),
                    borderColor: '#c95b91',
                    borderWidth: 2.5,
                    backgroundColor: gradient,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#c95b91',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#c95b91',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a202c',
                        titleColor: '#94a3b8',
                        bodyColor: '#fff',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: ctx => ` ${ctx.parsed.y} transaksi`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f8fafc' },
                        ticks: { color: '#cbd5e0', font: { size: 12 } },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#cbd5e0', font: { size: 12 } },
                        border: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection