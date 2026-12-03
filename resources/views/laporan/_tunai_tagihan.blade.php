<style>
    .tt-kpi-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 16px 18px;
        height: 100%;
    }
    .tt-kpi-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        color: #6c757d;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .tt-kpi-value {
        font-size: 22px;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    .tt-kpi-sub {
        font-size: 12px;
        color: #6c757d;
    }
    .tt-metode-group .btn {
        border-color: #dee2e6;
        font-size: 13px;
        font-weight: 500;
        padding: 6px 14px;
    }
    .tt-metode-group .btn.active {
        background-color: #1d5bd6;
        border-color: #1d5bd6;
        color: #fff;
    }
    .tt-table th {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: #6c757d;
        letter-spacing: 0.4px;
        white-space: nowrap;
        border-bottom: 1px solid #e9ecef !important;
        background: #f8f9fa;
    }
    .tt-table td {
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }
    .tt-admin-btn {
        color: #1d5bd6;
        font-weight: 600;
        text-decoration: none;
        padding: 0;
        border: 0;
        background: transparent;
        text-align: left;
    }
    .tt-admin-btn:hover {
        text-decoration: underline;
    }
    .tt-admin-row.is-selected {
        background-color: #f0f5ff !important;
    }
    .tt-mini-box {
        border-radius: 8px;
        padding: 12px 14px;
        height: 100%;
    }
    .tt-mini-tunai {
        background: #eef4ff;
    }
    .tt-mini-tagihan {
        background: #fff8e6;
    }
    .tt-verif-pill {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .tt-exp-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px solid #f1f3f5;
    }
    .tt-exp-row:last-child {
        border-bottom: 0;
    }
</style>

<!-- Filter Form -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('laporan.index') }}" id="ttFilterForm">
            <input type="hidden" name="type" value="tunai_tagihan">
            <input type="hidden" name="metode" id="ttMetodeInput" value="{{ $metode }}">

            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-end gap-3">
                    <div>
                        <label class="form-label small fw-semibold text-muted mb-1">Pilih Bulan</label>
                        <input type="month" class="form-control" name="tanggal" value="{{ $tanggal }}" required style="min-width: 170px;">
                    </div>

                    <div>
                        <label class="form-label small fw-semibold text-muted mb-1 d-block">Metode</label>
                        <div class="btn-group tt-metode-group" role="group" aria-label="Filter Metode">
                            <button type="button" class="btn btn-outline-secondary {{ $metode === 'semua' ? 'active' : '' }}" data-metode="semua">Semua</button>
                            <button type="button" class="btn btn-outline-secondary {{ $metode === 'Tunai' ? 'active' : '' }}" data-metode="Tunai">Tunai</button>
                            <button type="button" class="btn btn-outline-secondary {{ $metode === 'Tagihan' ? 'active' : '' }}" data-metode="Tagihan">Tagihan</button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-semibold text-muted mb-1">Admin / User</label>
                        <select name="admin_id" class="form-select" style="min-width: 190px;">
                            <option value="">Semua Admin</option>
                            @foreach($kasirUsers as $kasir)
                                <option value="{{ $kasir->id }}" {{ (string) $adminId === (string) $kasir->id ? 'selected' : '' }}>
                                    {{ $kasir->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-primary px-3">
                        <i class="ti ti-search me-1"></i>Tampilkan
                    </button>
                    <a href="{{ route('laporan.index', ['type' => 'tunai_tagihan', 'tanggal' => date('Y-m')]) }}"
                       class="btn btn-outline-secondary px-3" title="Reset Filter">
                        <i class="ti ti-refresh me-1"></i>Reset
                    </a>
                    <a href="{{ route('laporan.export', ['type' => 'tunai_tagihan', 'tanggal' => $tanggal, 'metode' => $metode, 'admin_id' => $adminId]) }}"
                       class="btn btn-success px-3">
                        <i class="ti ti-file-export me-1"></i>Export Excel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 4 KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="tt-kpi-card shadow-sm">
            <div class="tt-kpi-label">TOTAL TUNAI</div>
            <div class="tt-kpi-value text-primary">Rp {{ number_format($ttSummary['total_tunai'], 0, ',', '.') }}</div>
            <div class="tt-kpi-sub">
                {{ number_format($ttSummary['tunai_trx'], 0, ',', '.') }} transaksi &middot; {{ $ttSummary['tunai_admin_count'] }} admin
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="tt-kpi-card shadow-sm">
            <div class="tt-kpi-label">TOTAL TAGIHAN</div>
            <div class="tt-kpi-value" style="color: #b45309;">Rp {{ number_format($ttSummary['total_tagihan'], 0, ',', '.') }}</div>
            <div class="tt-kpi-sub">
                {{ number_format($ttSummary['tagihan_trx'], 0, ',', '.') }} transaksi &middot; {{ $ttSummary['tagihan_admin_count'] }} admin
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="tt-kpi-card shadow-sm">
            <div class="tt-kpi-label">TAGIHAN LEWAT JATUH TEMPO</div>
            <div class="tt-kpi-value text-danger">Rp {{ number_format($ttSummary['total_lewat_jt'], 0, ',', '.') }}</div>
            <div class="tt-kpi-sub">
                {{ number_format($ttSummary['lewat_jt_trx'], 0, ',', '.') }} transaksi &middot; {{ $ttSummary['lewat_jt_admin_count'] }} admin
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="tt-kpi-card shadow-sm">
            <div class="tt-kpi-label">PORSI DARI PENDAPATAN {{ $ttSummary['month_short'] }}</div>
            <div class="tt-kpi-value text-success">{{ number_format($ttSummary['porsi_persen'], 1, ',', '.') }}%</div>
            <div class="tt-kpi-sub">
                dari Rp {{ number_format($ttSummary['all_tenant_pendapatan'], 0, ',', '.') }} &middot; {{ number_format($ttSummary['all_tenant_trx'], 0, ',', '.') }} trx
            </div>
        </div>
    </div>
</div>

<!-- Main 2-Column Content -->
<div class="row g-4">
    <!-- Left Table: Rekap per Admin -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="card-title mb-0 fw-semibold">Rekap per Admin &mdash; Tunai &amp; Tagihan</h5>
                <span class="small text-muted">Klik nama admin untuk melihat detail</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 tt-table">
                        <thead>
                            <tr>
                                <th class="ps-3">ADMIN</th>
                                <th class="text-end">TRX</th>
                                <th class="text-end">TUNAI</th>
                                <th class="text-end">TAGIHAN</th>
                                <th class="text-end">LEWAT JT</th>
                                <th class="text-end">BELUM JT</th>
                                <th class="text-end pe-3">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ttAdmins as $idx => $row)
                                <tr class="tt-admin-row {{ $idx === 0 ? 'is-selected' : '' }}" data-admin-index="{{ $idx }}">
                                    <td class="ps-3">
                                        <button type="button" class="tt-admin-btn" onclick="selectTtAdmin({{ $idx }})">
                                            {{ $row['name'] }}
                                        </button>
                                    </td>
                                    <td class="text-end">{{ number_format($row['trx_count'], 0, ',', '.') }}</td>
                                    <td class="text-end text-primary">
                                        {!! $row['tunai_total'] > 0 ? 'Rp ' . number_format($row['tunai_total'], 0, ',', '.') : '<span class="text-muted">&mdash;</span>' !!}
                                    </td>
                                    <td class="text-end" style="color: #b45309;">
                                        {!! $row['tagihan_total'] > 0 ? 'Rp ' . number_format($row['tagihan_total'], 0, ',', '.') : '<span class="text-muted">&mdash;</span>' !!}
                                    </td>
                                    <td class="text-end text-danger fw-semibold">
                                        {!! $row['lewat_jt_total'] > 0 ? 'Rp ' . number_format($row['lewat_jt_total'], 0, ',', '.') : '<span class="text-muted fw-normal">&mdash;</span>' !!}
                                    </td>
                                    <td class="text-end">
                                        {!! $row['belum_jt_total'] > 0 ? 'Rp ' . number_format($row['belum_jt_total'], 0, ',', '.') : '<span class="text-muted">&mdash;</span>' !!}
                                    </td>
                                    <td class="text-end fw-bold pe-3">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="ti ti-database-off me-2"></i>Tidak ada data transaksi Tunai &amp; Tagihan pada periode ini
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if(count($ttAdmins) > 0)
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td class="ps-3">TOTAL</td>
                                    <td class="text-end">{{ number_format($ttSummary['total_trx'], 0, ',', '.') }}</td>
                                    <td class="text-end text-primary">Rp {{ number_format($ttSummary['total_tunai'], 0, ',', '.') }}</td>
                                    <td class="text-end" style="color: #b45309;">Rp {{ number_format($ttSummary['total_tagihan'], 0, ',', '.') }}</td>
                                    <td class="text-end text-danger">Rp {{ number_format($ttSummary['total_lewat_jt'], 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($ttSummary['total_belum_jt'], 0, ',', '.') }}</td>
                                    <td class="text-end pe-3">Rp {{ number_format($ttSummary['grand_total'], 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Detail Admin -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body" id="ttDetailPanel">
                @if(count($ttAdmins) > 0)
                    <div class="small fw-bold text-uppercase text-muted mb-1" style="letter-spacing: 0.5px;">DETAIL ADMIN</div>
                    <h5 class="fw-bold mb-1" id="ttDetailName"></h5>
                    <p class="small text-muted mb-3" id="ttDetailSub"></p>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="tt-mini-box tt-mini-tunai">
                                <div class="small fw-semibold text-primary mb-1">Tunai</div>
                                <div class="fw-bold text-dark" id="ttDetailTunaiVal"></div>
                                <div class="text-muted" style="font-size: 11px;" id="ttDetailTunaiTrx"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="tt-mini-box tt-mini-tagihan">
                                <div class="small fw-semibold mb-1" style="color: #b45309;">Tagihan</div>
                                <div class="fw-bold text-dark" id="ttDetailTagihanVal"></div>
                                <div class="text-muted" style="font-size: 11px;" id="ttDetailTagihanSub"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="small fw-semibold text-muted mb-2">Per minggu ({{ $ttSummary['month_name'] }})</div>
                        <div style="height: 150px;">
                            <canvas id="ttWeeklyChart"></canvas>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2 small text-muted">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width: 10px; height: 10px; background: #2563eb; border-radius: 2px; display: inline-block;"></span> Tunai
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width: 10px; height: 10px; background: #f59e0b; border-radius: 2px; display: inline-block;"></span> Tagihan
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="small fw-semibold text-muted mb-2">Status verifikasi</div>
                        <div class="d-flex flex-wrap gap-2" id="ttDetailVerif"></div>
                    </div>

                    <div>
                        <div class="small fw-semibold text-muted mb-2">Per ekspedisi (tunai + tagihan)</div>
                        <div id="ttDetailEkspedisi"></div>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="ti ti-user-off fs-2 d-block mb-2"></i>
                        Pilih periode dengan transaksi kasir untuk melihat detail admin.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<p class="small text-muted mt-3 mb-0">
    Data transaksi {{ $ttSummary['period_range'] }} (metode Tunai &amp; Tagihan).
    Lewat JT = tanggal jatuh tempo sebelum {{ $ttSummary['today_label'] }} dan transaksi masih berstatus Tagihan.
</p>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Metode segmented buttons
        document.querySelectorAll('.tt-metode-group button').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('ttMetodeInput').value = this.dataset.metode;
                document.getElementById('ttFilterForm').submit();
            });
        });

        const ttAdmins = @json($ttAdmins);
        const ttWeekLabels = @json($ttWeekLabels);
        let weeklyChart = null;

        function formatRp(val) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(val || 0));
        }

        function formatNum(val) {
            return new Intl.NumberFormat('id-ID').format(val || 0);
        }

        window.selectTtAdmin = function(index) {
            const admin = ttAdmins[index];
            if (!admin) return;

            document.querySelectorAll('.tt-admin-row').forEach(function(tr) {
                tr.classList.toggle('is-selected', parseInt(tr.dataset.adminIndex, 10) === index);
            });

            document.getElementById('ttDetailName').textContent = admin.name;
            const porsiStr = String(admin.porsi_admin).replace('.', ',');
            document.getElementById('ttDetailSub').textContent =
                `Tunai + tagihan = ${porsiStr}% dari total pendapatan admin ${formatRp(admin.all_pendapatan_admin)}`;

            document.getElementById('ttDetailTunaiVal').textContent = formatRp(admin.tunai_total);
            document.getElementById('ttDetailTunaiTrx').textContent = `${formatNum(admin.tunai_trx)} transaksi`;

            document.getElementById('ttDetailTagihanVal').textContent = formatRp(admin.tagihan_total);
            document.getElementById('ttDetailTagihanSub').textContent =
                `${formatNum(admin.tagihan_trx)} trx · lewat JT ${formatRp(admin.lewat_jt_total)}`;

            // Status verifikasi pills
            const verif = admin.verifikasi || { valid: 0, tidak_valid: 0, belum_verif: 0 };
            document.getElementById('ttDetailVerif').innerHTML = `
                <span class="tt-verif-pill" style="background: #dcfce7; color: #166534;">Valid ${formatNum(verif.valid)}</span>
                <span class="tt-verif-pill" style="background: #fee2e2; color: #991b1b;">Tidak valid ${formatNum(verif.tidak_valid)}</span>
                <span class="tt-verif-pill" style="background: #f1f3f5; color: #495057;">Belum verif ${formatNum(verif.belum_verif)}</span>
            `;

            // Per ekspedisi list
            const expContainer = document.getElementById('ttDetailEkspedisi');
            if (admin.ekspedisi && admin.ekspedisi.length > 0) {
                expContainer.innerHTML = admin.ekspedisi.map(function(item) {
                    const safeName = item.name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    return `<div class="tt-exp-row"><span>${safeName}</span><span class="fw-semibold">${formatRp(item.total)}</span></div>`;
                }).join('');
            } else {
                expContainer.innerHTML = '<div class="small text-muted">Tidak ada data ekspedisi</div>';
            }

            // Weekly Bar Chart
            const canvas = document.getElementById('ttWeeklyChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (weeklyChart) weeklyChart.destroy();

            weeklyChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ttWeekLabels,
                    datasets: [
                        {
                            label: 'Tunai',
                            data: admin.weekly_tunai || [],
                            backgroundColor: '#2563eb',
                            borderRadius: 4,
                        },
                        {
                            label: 'Tagihan',
                            data: admin.weekly_tagihan || [],
                            backgroundColor: '#f59e0b',
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + formatRp(context.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            display: false,
                            grid: { display: false }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });
        };

        if (ttAdmins.length > 0) {
            selectTtAdmin(0);
        }
    });
</script>
