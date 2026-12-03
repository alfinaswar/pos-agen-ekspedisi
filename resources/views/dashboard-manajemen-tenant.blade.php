@extends(auth()->user()->role === 'Superadmin' ? 'layouts.app-manajemen-tenant' : 'layouts.app')

@section('page-title', 'Dashboard Manajemen Tenant')

@section('content')
<div class="container-fluid">
    <!-- Page Header + Quick Actions -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <div>
            <h4 class="m-0 fw-bold text-dark">
                <i class="ti ti-dashboard me-2 text-primary"></i>Dashboard Manajemen Tenant
            </h4>
            <p class="text-muted small mb-0 mt-1">Ringkasan performa SaaS, status langganan tenant, tagihan, dan pendaftaran baru.</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('tenant.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="ti ti-building-plus me-1"></i>Tambah Tenant
            </a>
            <a href="{{ route('tagihan-pembayaran.create') }}" class="btn btn-success btn-sm px-3">
                <i class="ti ti-file-invoice me-1"></i>Buat Tagihan
            </a>
            <a href="#pendaftaran-terbaru" class="btn btn-outline-primary btn-sm px-3 position-relative">
                <i class="ti ti-user-plus me-1"></i>Pendaftaran
                @if($Data['PendaftaranPending'] > 0)
                    <span class="badge bg-danger rounded-pill ms-1">{{ $Data['PendaftaranPending'] }}</span>
                @endif
            </a>
            <a href="{{ route('master-paket-harga.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="ti ti-packages me-1"></i>Paket Harga
            </a>
        </div>
    </div>

    <!-- Row 1: 4 KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tenant.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                    <i class="ti ti-building text-primary fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Total Tenant</h6>
                                <h3 class="mb-1 fw-bold text-dark">{{ $Data['TotalTenant'] }}</h3>
                                <div class="small">
                                    <span class="text-success fw-semibold">{{ $Data['TenantAktif'] }} Aktif</span>
                                    <span class="text-muted mx-1">&middot;</span>
                                    <span class="text-danger">{{ $Data['TenantExpired'] }} Expired</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tagihan-pembayaran.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="ti ti-cash text-success fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Total Pendapatan</h6>
                                <h4 class="mb-1 fw-bold text-success">Rp {{ number_format($Data['TotalPendapatan'], 0, ',', '.') }}</h4>
                                <div class="small text-muted">
                                    Bulan ini: <strong class="text-dark">Rp {{ number_format($Data['PendapatanBulanIni'], 0, ',', '.') }}</strong>
                                    @if($Data['GrowthPendapatan'] != 0)
                                        <span class="badge ms-1 {{ $Data['GrowthPendapatan'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                            {{ $Data['GrowthPendapatan'] > 0 ? '+' : '' }}{{ $Data['GrowthPendapatan'] }}%
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="{{ route('tagihan-pembayaran.index') }}" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="ti ti-receipt text-warning fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Tagihan Belum Lunas</h6>
                                <h3 class="mb-1 fw-bold text-warning">
                                    {{ $Data['TotalTagihanBelumBayar'] + $Data['TotalTagihanTerlambat'] }}
                                </h3>
                                <div class="small">
                                    <span class="text-danger fw-semibold">Rp {{ number_format($Data['NominalBelumBayar'], 0, ',', '.') }}</span>
                                    @if($Data['TotalTagihanTerlambat'] > 0)
                                        <span class="text-muted mx-1">&middot;</span>
                                        <span class="text-danger">{{ $Data['TotalTagihanTerlambat'] }} Terlambat</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-xl-3">
            <a href="#pendaftaran-terbaru" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                    <i class="ti ti-user-plus text-info fs-3"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1 small text-uppercase fw-semibold">Pendaftaran Pending</h6>
                                <h3 class="mb-1 fw-bold text-info">{{ $Data['PendaftaranPending'] }}</h3>
                                <div class="small text-muted">
                                    Hari ini: <strong class="text-dark">{{ $Data['PendaftaranHariIni'] }}</strong> pendaftar baru
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Row 2: Alerts -->
    @if($Data['SubscriptionAkanHabis'] > 0 || $Data['TotalTagihanTerlambat'] > 0)
        <div class="row g-3 mb-4">
            @if($Data['SubscriptionAkanHabis'] > 0)
                <div class="col-md-6">
                    <div class="alert alert-warning d-flex align-items-center justify-content-between mb-0 shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-alert-triangle fs-2 me-3"></i>
                            <div>
                                <strong>{{ $Data['SubscriptionAkanHabis'] }} Tenant</strong> langganan akan habis dalam 7 hari.<br>
                                <small>Segera buat tagihan perpanjangan agar layanan tidak terhenti.</small>
                            </div>
                        </div>
                        <a href="{{ route('tagihan-pembayaran.create') }}" class="btn btn-sm btn-warning fw-semibold ms-2 text-nowrap">
                            Buat Tagihan
                        </a>
                    </div>
                </div>
            @endif
            @if($Data['TotalTagihanTerlambat'] > 0)
                <div class="col-md-6">
                    <div class="alert alert-danger d-flex align-items-center justify-content-between mb-0 shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-clock-exclamation fs-2 me-3"></i>
                            <div>
                                <strong>{{ $Data['TotalTagihanTerlambat'] }} Tagihan</strong> melewati jatuh tempo.<br>
                                <small>Perlu penagihan atau konfirmasi pembayaran segera.</small>
                            </div>
                        </div>
                        <a href="{{ route('tagihan-pembayaran.index') }}" class="btn btn-sm btn-danger fw-semibold ms-2 text-nowrap">
                            Cek Tagihan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Row 3: Actionable Tables (Expiring Tenants & Pending Invoices) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="ti ti-hourglass-low me-2 text-warning"></i>Tenant Akan Habis &amp; Expired
                    </h6>
                    <a href="{{ route('tenant.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Tenant</th>
                                    <th>Berakhir</th>
                                    <th>Sisa / Status</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Data['TenantExpiringList'] as $tenant)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold text-dark">{{ $tenant['Nama'] }}</div>
                                            <small class="text-muted">{{ $tenant['Kode'] }}</small>
                                        </td>
                                        <td class="small">{{ $tenant['TanggalAkhirSubscription'] }}</td>
                                        <td>
                                            @if($tenant['StatusSubscription'] === 'Expired' || ($tenant['RemainingDays'] !== null && $tenant['RemainingDays'] < 0))
                                                <span class="badge bg-danger-subtle text-danger">Expired</span>
                                            @elseif($tenant['RemainingDays'] === 0)
                                                <span class="badge bg-warning-subtle text-warning">Hari ini</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">{{ $tenant['RemainingDays'] }} hari lagi</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('tagihan-pembayaran.create') }}" class="btn btn-sm btn-outline-primary">
                                                Perpanjang
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">
                                            <i class="ti ti-circle-check text-success me-1"></i>Semua tenant aktif dalam kondisi aman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="ti ti-file-alert me-2 text-danger"></i>Tagihan Perlu Tindak Lanjut
                    </h6>
                    <a href="{{ route('tagihan-pembayaran.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">No. Tagihan / Tenant</th>
                                    <th class="text-end">Nominal</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Data['TagihanPendingList'] as $inv)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold text-dark">{{ $inv['NomorTagihan'] }}</div>
                                            <small class="text-muted">{{ $inv['NamaTenant'] }}</small>
                                        </td>
                                        <td class="text-end fw-semibold small">Rp {{ number_format($inv['JumlahTagihan'], 0, ',', '.') }}</td>
                                        <td class="small">{{ $inv['TanggalJatuhTempo'] }}</td>
                                        <td>
                                            @if($inv['StatusPembayaran'] === 'Terlambat')
                                                <span class="badge bg-danger-subtle text-danger">Terlambat</span>
                                            @elseif($inv['StatusPembayaran'] === 'Menunggu Verifikasi')
                                                <span class="badge bg-info-subtle text-info">Verifikasi</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">Belum Bayar</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('tagihan-pembayaran.show', $inv['id']) }}" class="btn btn-sm btn-outline-secondary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4 small">
                                            <i class="ti ti-circle-check text-success me-1"></i>Tidak ada tagihan tertunggak.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Charts (Revenue 6M, Tenant Growth 6M, Subscription Status) -->
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="ti ti-chart-bar me-2 text-success"></i>Pendapatan SaaS (6 Bulan)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 260px;">
                        <canvas id="PendapatanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="ti ti-chart-line me-2 text-primary"></i>Pertumbuhan Tenant (6 Bulan)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 260px;">
                        <canvas id="PertumbuhanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="ti ti-chart-donut me-2 text-info"></i>Status Tenant</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center">
                    <div style="height: 200px;">
                        <canvas id="StatusTenantChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-around text-center mt-3 small">
                        <div>
                            <div class="fw-bold text-success">{{ $Data['TenantAktif'] }}</div>
                            <span class="text-muted">Aktif</span>
                        </div>
                        <div>
                            <div class="fw-bold text-danger">{{ $Data['TenantExpired'] }}</div>
                            <span class="text-muted">Expired</span>
                        </div>
                        <div>
                            <div class="fw-bold text-secondary">{{ $Data['TenantNonaktif'] }}</div>
                            <span class="text-muted">Nonaktif</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 5: Top 5 Tenant & Pendaftaran Terbaru -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="ti ti-trophy me-2 text-warning"></i>Top 5 Tenant by Revenue</h6>
                    <a href="{{ route('tenant.index') }}" class="small text-decoration-none">Kelola Tenant</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="text-center" style="width: 48px;">#</th>
                                    <th>Nama Tenant</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Total Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Data['TopTenant'] as $Index => $Item)
                                    <tr>
                                        <td class="text-center fw-semibold">{{ $Index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $Item['NamaTenant'] ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $Item['KodeTenant'] }}</small>
                                        </td>
                                        <td>
                                            @if($Item['StatusSubscription'] === 'Aktif')
                                                <span class="badge bg-success-subtle text-success">Aktif</span>
                                            @elseif($Item['StatusSubscription'] === 'Expired')
                                                <span class="badge bg-danger-subtle text-danger">Expired</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">{{ $Item['StatusSubscription'] ?? '-' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <span class="fw-bold text-success">Rp {{ number_format($Item['TotalRevenue'], 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">Belum ada data pendapatan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6" id="pendaftaran-terbaru">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="ti ti-user-check me-2 text-info"></i>Pendaftaran Tenant Terbaru</h6>
                    <span class="small text-muted">5 terbaru</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Pendaftar</th>
                                    <th>Paket</th>
                                    <th>Bayar</th>
                                    <th>Verifikasi</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($Data['PendaftaranTerbaru'] as $reg)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-semibold text-dark">{{ $reg['Nama'] }}</div>
                                            <small class="text-muted">{{ $reg['NamaPIC'] }} &middot; {{ $reg['Tanggal'] }}</small>
                                        </td>
                                        <td class="small">{{ $reg['NamaPaket'] }}</td>
                                        <td>
                                            @if($reg['PaymentStatus'] === 'PAID')
                                                <span class="badge bg-success-subtle text-success">PAID</span>
                                            @elseif($reg['PaymentStatus'] === 'FAILED')
                                                <span class="badge bg-danger-subtle text-danger">FAILED</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">{{ $reg['PaymentStatus'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reg['Status'] === 'Y')
                                                <span class="badge bg-success-subtle text-success">Disetujui</span>
                                            @elseif($reg['Status'] === 'N')
                                                <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('pendaftaran-tenant.show', $reg['id']) }}" class="btn btn-sm btn-outline-primary">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4 small">Belum ada pendaftaran tenant.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Pendapatan SaaS 6 Bulan
        const pendapatanCtx = document.getElementById('PendapatanChart').getContext('2d');
        new Chart(pendapatanCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_column($Data['Pendapatan6Bulan'], 'Month')) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode(array_column($Data['Pendapatan6Bulan'], 'Total')) !!},
                    backgroundColor: '#198754',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.parsed.y || 0);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (val) {
                                if (val >= 1000000) return (val / 1000000).toFixed(1) + ' jt';
                                if (val >= 1000) return (val / 1000).toFixed(0) + ' rb';
                                return val;
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });

        // 2. Pertumbuhan Tenant 6 Bulan
        const pertumbuhanCtx = document.getElementById('PertumbuhanChart').getContext('2d');
        new Chart(pertumbuhanCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($Data['PertumbuhanTenant'], 'Month')) !!},
                datasets: [{
                    label: 'Tenant Baru',
                    data: {!! json_encode(array_column($Data['PertumbuhanTenant'], 'Count')) !!},
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 3. Status Subscription Tenant
        const statusCtx = document.getElementById('StatusTenantChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Expired', 'Nonaktif'],
                datasets: [{
                    data: [
                        {{ (int) $Data['TenantAktif'] }},
                        {{ (int) $Data['TenantExpired'] }},
                        {{ (int) $Data['TenantNonaktif'] }}
                    ],
                    backgroundColor: ['#198754', '#dc3545', '#6c757d'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
