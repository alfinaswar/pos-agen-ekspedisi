<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPendapatanExport;
use App\Exports\LaporanPerDivisiExport;
use App\Exports\LaporanPerUserExport;
use App\Exports\LaporanTunaiTagihanExport;
use App\Models\Divisi;
use App\Models\Transaksi;
use App\Models\Ekspedisi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'harian');

        $defaultDate = ($type === 'harian') ? date('Y-m-d') : date('Y-m');
        $tanggal = $request->get('tanggal', $defaultDate);
        $date = Carbon::parse($tanggal);

        // Ambil kode tenant dari user login
        $kodeTenant = Auth::user()->KodeTenant;

        if ($type === 'tunai_tagihan') {
            $metode = $request->get('metode', 'semua');
            if (!in_array($metode, ['semua', 'Tunai', 'Tagihan'], true)) {
                $metode = 'semua';
            }
            $adminId = $request->get('admin_id');

            $tunaiTagihan = $this->buildTunaiTagihanData($kodeTenant, $date, $metode, $adminId);

            return view('laporan.index', [
                'type' => $type,
                'tanggal' => $date->format('Y-m'),
                'metode' => $metode,
                'adminId' => $adminId,
                'kasirUsers' => $tunaiTagihan['kasirUsers'],
                'ttSummary' => $tunaiTagihan['summary'],
                'ttAdmins' => $tunaiTagihan['adminRows'],
                'ttWeekLabels' => $tunaiTagihan['weekLabels'],
                // Defaults for unused shared variables
                'data' => collect(),
                'dataWithPercentage' => collect(),
                'totalTransaksi' => 0,
                'totalPendapatan' => 0,
                'chartLabels' => [],
                'chartData' => [],
                'expeditionNames' => [],
            ]);
        }

        // 1. Tentukan Range Tanggal
        if ($type === 'harian') {
            $startDate = $date->copy()->startOfDay();
            $endDate = $date->copy()->endOfDay();
        } else {
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
        }

        // 2. Query Data Berdasarkan Tipe
        if ($type === 'per_user') {
            $data = Transaksi::with('userCreate')
                ->whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('UserCreate', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('UserCreate')
                ->orderBy('total_pendapatan', 'desc')
                ->get();

            $chartLabels = $data->pluck('userCreate.name')->map(fn($n) => $n ?: 'Tidak Diketahui')->toArray();
            $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();

            // ✅ BREAKDOWN: Nominal per Ekspedisi untuk setiap User
            foreach ($data as $row) {
                $breakdownData = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                    ->where('UserCreate', $row->UserCreate)
                    ->where('KodeTenant', $kodeTenant)
                    ->select('Ekspedisi', DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                    ->groupBy('Ekspedisi')
                    ->get();

                $breakdown = [];
                foreach ($breakdownData as $exp) {
                    $breakdown[] = [
                        'name' => $expeditionNames[$exp->Ekspedisi] ?? 'Ekspedisi ' . $exp->Ekspedisi,
                        'total_pendapatan' => $exp->total_pendapatan
                    ];
                }
                $row->breakdown_data = $breakdown;
            }

        } elseif ($type === 'per_divisi') {
            $data = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('Divisi', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('Divisi')
                ->get();

            $data = $data->sortByDesc('jumlah_transaksi')->values();
            $chartLabels = $data->pluck('getDivisi.Nama')->map(fn($n) => $n ?: 'Tanpa Divisi')->toArray();
            $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();

            // ✅ BREAKDOWN: Nominal per Ekspedisi untuk setiap Divisi
            foreach ($data as $row) {
                $breakdownData = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                    ->where('Divisi', $row->Divisi)
                    ->where('KodeTenant', $kodeTenant)
                    ->select('Ekspedisi', DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                    ->groupBy('Ekspedisi')
                    ->get();

                $breakdown = [];
                foreach ($breakdownData as $exp) {
                    $breakdown[] = [
                        'name' => $expeditionNames[$exp->Ekspedisi] ?? 'Ekspedisi ' . $exp->Ekspedisi,
                        'total_pendapatan' => $exp->total_pendapatan
                    ];
                }
                $row->breakdown_data = $breakdown; // Disamakan key-nya agar JS lebih mudah
            }

        } else {
            // Harian & Bulanan (Group by Ekspedisi)
            $data = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('Ekspedisi', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('Ekspedisi')
                ->orderBy('total_pendapatan', 'desc')
                ->get();

            // Join ke master Divisi
            $divisiNames = Divisi::pluck('Nama', 'id')->toArray();
            $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();
            $chartLabels = $data->pluck('Ekspedisi')->map(function ($id) use ($expeditionNames) {
                return $expeditionNames[$id] ?? 'Ekspedisi ' . $id;
            })->toArray();

            // ✅ BREAKDOWN: Nominal per Divisi untuk setiap Ekspedisi
            foreach ($data as $row) {
                $breakdownData = Transaksi::with('getDivisi')->whereBetween('Tanggal', [$startDate, $endDate])
                    ->where('Ekspedisi', $row->Ekspedisi)
                    ->where('KodeTenant', $kodeTenant)
                    ->select('Divisi', DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                    ->groupBy('Divisi')
                    ->get();

                $breakdown = [];
                foreach ($breakdownData as $div) {
                    $breakdown[] = [
                        'name' => $div->getDivisi->Nama ?: 'Tanpa Divisi',
                        'total_pendapatan' => $div->total_pendapatan
                    ];
                }
                $row->breakdown_data = $breakdown;
            }
        }

        // 3. Hitung Total & Persentase
        $totalTransaksi = $data->sum('jumlah_transaksi');
        $totalPendapatan = $data->sum('total_pendapatan');

        $dataWithPercentage = $data->map(function ($item) use ($totalPendapatan) {
            $item->persentase = $totalPendapatan > 0 ? round(($item->total_pendapatan / $totalPendapatan) * 100, 1) : 0;
            return $item;
        });

        $chartData = $data->pluck('total_pendapatan')->toArray();

        return view('laporan.index', compact(
            'type',
            'tanggal',
            'data',
            'dataWithPercentage',
            'totalTransaksi',
            'totalPendapatan',
            'chartLabels',
            'chartData',
            'expeditionNames'
        ));
    }

    public function exportExcel(Request $request)
    {
        $type = $request->get('type', 'harian');
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        $date = Carbon::parse($tanggal);

        // Ambil kode tenant dari user login
        $kodeTenant = Auth::user()->KodeTenant;

        if ($type === 'tunai_tagihan') {
            $metode = $request->get('metode', 'semua');
            if (!in_array($metode, ['semua', 'Tunai', 'Tagihan'], true)) {
                $metode = 'semua';
            }
            $adminId = $request->get('admin_id');

            $tunaiTagihan = $this->buildTunaiTagihanData($kodeTenant, $date, $metode, $adminId);

            return view('laporan.index', [
                'type' => $type,
                'tanggal' => $date->format('Y-m'),
                'metode' => $metode,
                'adminId' => $adminId,
                'kasirUsers' => $tunaiTagihan['kasirUsers'],
                'ttSummary' => $tunaiTagihan['summary'],
                'ttAdmins' => $tunaiTagihan['adminRows'],
                'ttWeekLabels' => $tunaiTagihan['weekLabels'],
                // Defaults for unused shared variables
                'data' => collect(),
                'dataWithPercentage' => collect(),
                'totalTransaksi' => 0,
                'totalPendapatan' => 0,
                'chartLabels' => [],
                'chartData' => [],
                'expeditionNames' => [],
            ]);
        }

        // 1. Tentukan range & nama file
        if ($type === 'harian') {
            $startDate = $date->copy()->startOfDay();
            $endDate = $date->copy()->endOfDay();
            $filename = "Laporan_Pendapatan_Harian_{$date->format('Y-m-d')}.xlsx";
        } else {
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
            $typeLabel = ucfirst(str_replace('_', ' ', $type)); // e.g., "Per User", "Per Divisi", "Bulanan"
            $filename = "Laporan_Pendapatan_{$typeLabel}_{$date->format('Y_m')}.xlsx";
        }

        // 2. Panggil Export Class yang SPESIFIK berdasarkan tipe
        if ($type === 'tunai_tagihan') {
            $metode = $request->get('metode', 'semua');
            if (!in_array($metode, ['semua', 'Tunai', 'Tagihan'], true)) {
                $metode = 'semua';
            }
            $adminId = $request->get('admin_id');
            $tunaiTagihan = $this->buildTunaiTagihanData($kodeTenant, $date, $metode, $adminId);
            $filename = "Laporan_Tunai_Tagihan_{$date->format('Y_m')}.xlsx";

            return Excel::download(
                new LaporanTunaiTagihanExport(
                    $tunaiTagihan['adminRows'],
                    $tunaiTagihan['summary'],
                    $date->format('Y-m'),
                    $metode
                ),
                $filename
            );
        } elseif ($type === 'per_user') {
            $data = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('UserCreate', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('UserCreate')->orderBy('total_pendapatan', 'desc')->get();

            return Excel::download(
                new LaporanPerUserExport($data, $data->sum('jumlah_transaksi'), $data->sum('total_pendapatan'), $tanggal),
                $filename
            );

        } elseif ($type === 'per_divisi') {
            $data = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('Divisi', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('Divisi')->orderBy('total_pendapatan', 'desc')->get();

            return Excel::download(
                new LaporanPerDivisiExport($data, $data->sum('jumlah_transaksi'), $data->sum('total_pendapatan'), $tanggal),
                $filename
            );

        } else {
            // Harian & Bulanan (Ekspedisi)
            $data = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
                ->where('KodeTenant', $kodeTenant)
                ->select('Ekspedisi', DB::raw('COUNT(*) as jumlah_transaksi'), DB::raw('SUM(PendapatanBersih) as total_pendapatan'))
                ->groupBy('Ekspedisi')->orderBy('total_pendapatan', 'desc')->get();

            $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();

            return Excel::download(
                new LaporanPendapatanExport($data, $data->sum('jumlah_transaksi'), $data->sum('total_pendapatan'), $type, $tanggal, $expeditionNames),
                $filename
            );
        }
    }

    private function buildTunaiTagihanData($kodeTenant, Carbon $date, string $metode, $adminId = null): array
    {
        $startDate = $date->copy()->startOfMonth();
        $endDate = $date->copy()->endOfMonth();
        $today = Carbon::today()->toDateString();

        $kasirUsers = User::where('KodeTenant', $kodeTenant)
            ->orderBy('name')
            ->get(['id', 'name']);

        $kasirMap = $kasirUsers->pluck('name', 'id')->toArray();

        $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();

        $daysInMonth = $date->daysInMonth;
        $weekBuckets = [
            ['label' => '1-7', 'min' => 1, 'max' => 7],
            ['label' => '8-14', 'min' => 8, 'max' => 14],
            ['label' => '15-21', 'min' => 15, 'max' => 21],
            ['label' => '22-28', 'min' => 22, 'max' => 28],
        ];
        if ($daysInMonth >= 29) {
            $weekBuckets[] = ['label' => '29-' . $daysInMonth, 'min' => 29, 'max' => $daysInMonth];
        }
        $weekLabels = array_column($weekBuckets, 'label');

        // Total pendapatan seluruh metode di bulan ini (untuk porsi %)
        $allTenantStats = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
            ->where('KodeTenant', $kodeTenant)
            ->selectRaw('COUNT(*) as total_trx, COALESCE(SUM(PendapatanBersih), 0) as total_pendapatan')
            ->first();

        $allTenantPendapatan = (float) ($allTenantStats->total_pendapatan ?? 0);
        $allTenantTrx = (int) ($allTenantStats->total_trx ?? 0);

        // Total pendapatan per user (semua metode) di bulan ini
        $allAdminPendapatanQuery = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
            ->where('KodeTenant', $kodeTenant);
        if (!empty($adminId)) {
            $allAdminPendapatanQuery->where('UserCreate', $adminId);
        }
        $allAdminPendapatan = $allAdminPendapatanQuery
            ->select('UserCreate', DB::raw('COALESCE(SUM(PendapatanBersih), 0) as total_pendapatan'))
            ->groupBy('UserCreate')
            ->pluck('total_pendapatan', 'UserCreate')
            ->toArray();

        $metodeFilter = $metode === 'semua' ? ['Tunai', 'Tagihan'] : [$metode];

        $transactionsQuery = Transaksi::whereBetween('Tanggal', [$startDate, $endDate])
            ->where('KodeTenant', $kodeTenant)
            ->whereIn('Metode', $metodeFilter);
        if (!empty($adminId)) {
            $transactionsQuery->where('UserCreate', $adminId);
        }
        $transactions = $transactionsQuery->get([
                'UserCreate',
                'Tanggal',
                'Ekspedisi',
                'Metode',
                'PendapatanBersih',
                'TanggalJatuhTempo',
                'Status',
            ]);

        $grouped = [];
        foreach ($transactions as $trx) {
            $uid = (string) $trx->UserCreate;
            if (!isset($grouped[$uid])) {
                $grouped[$uid] = [
                    'user_id' => $uid,
                    'name' => $kasirMap[$uid] ?? 'User #' . $uid,
                    'trx_count' => 0,
                    'tunai_total' => 0.0,
                    'tunai_trx' => 0,
                    'tagihan_total' => 0.0,
                    'tagihan_trx' => 0,
                    'lewat_jt_total' => 0.0,
                    'lewat_jt_trx' => 0,
                    'belum_jt_total' => 0.0,
                    'belum_jt_trx' => 0,
                    'total' => 0.0,
                    'weekly_tunai' => array_fill(0, count($weekBuckets), 0.0),
                    'weekly_tagihan' => array_fill(0, count($weekBuckets), 0.0),
                    'verifikasi' => ['valid' => 0, 'tidak_valid' => 0, 'belum_verif' => 0],
                    'ekspedisi_map' => [],
                ];
            }

            $amount = (float) ($trx->PendapatanBersih ?? 0);
            $grouped[$uid]['trx_count']++;
            $grouped[$uid]['total'] += $amount;

            $day = (int) Carbon::parse($trx->Tanggal)->day;
            $weekIdx = 0;
            foreach ($weekBuckets as $idx => $bucket) {
                if ($day >= $bucket['min'] && $day <= $bucket['max']) {
                    $weekIdx = $idx;
                    break;
                }
            }

            if ($trx->Metode === 'Tunai') {
                $grouped[$uid]['tunai_total'] += $amount;
                $grouped[$uid]['tunai_trx']++;
                $grouped[$uid]['weekly_tunai'][$weekIdx] += $amount;
            } elseif ($trx->Metode === 'Tagihan') {
                $grouped[$uid]['tagihan_total'] += $amount;
                $grouped[$uid]['tagihan_trx']++;
                $grouped[$uid]['weekly_tagihan'][$weekIdx] += $amount;

                $jt = $trx->TanggalJatuhTempo ? Carbon::parse($trx->TanggalJatuhTempo)->toDateString() : null;
                if ($jt !== null && $jt < $today) {
                    $grouped[$uid]['lewat_jt_total'] += $amount;
                    $grouped[$uid]['lewat_jt_trx']++;
                } else {
                    $grouped[$uid]['belum_jt_total'] += $amount;
                    $grouped[$uid]['belum_jt_trx']++;
                }
            }

            if ($trx->Status === 'Y') {
                $grouped[$uid]['verifikasi']['valid']++;
            } elseif ($trx->Status === 'N') {
                $grouped[$uid]['verifikasi']['tidak_valid']++;
            } else {
                $grouped[$uid]['verifikasi']['belum_verif']++;
            }

            $expName = $expeditionNames[$trx->Ekspedisi] ?? ('Ekspedisi ' . $trx->Ekspedisi);
            $grouped[$uid]['ekspedisi_map'][$expName] = ($grouped[$uid]['ekspedisi_map'][$expName] ?? 0.0) + $amount;
        }

        $adminRows = [];
        foreach ($grouped as $uid => $row) {
            $allAdminTotal = (float) ($allAdminPendapatan[$uid] ?? 0);
            $row['all_pendapatan_admin'] = $allAdminTotal;
            $row['porsi_admin'] = $allAdminTotal > 0 ? round(($row['total'] / $allAdminTotal) * 100, 1) : 0;

            arsort($row['ekspedisi_map']);
            $ekspedisiList = [];
            foreach ($row['ekspedisi_map'] as $name => $val) {
                $ekspedisiList[] = ['name' => $name, 'total' => $val];
            }
            $row['ekspedisi'] = $ekspedisiList;
            unset($row['ekspedisi_map']);

            $adminRows[] = $row;
        }

        usort($adminRows, fn($a, $b) => $b['total'] <=> $a['total']);

        $totalTunai = array_sum(array_column($adminRows, 'tunai_total'));
        $tunaiTrx = array_sum(array_column($adminRows, 'tunai_trx'));
        $tunaiAdminCount = count(array_filter($adminRows, fn($r) => $r['tunai_trx'] > 0));

        $totalTagihan = array_sum(array_column($adminRows, 'tagihan_total'));
        $tagihanTrx = array_sum(array_column($adminRows, 'tagihan_trx'));
        $tagihanAdminCount = count(array_filter($adminRows, fn($r) => $r['tagihan_trx'] > 0));

        $totalLewatJt = array_sum(array_column($adminRows, 'lewat_jt_total'));
        $lewatJtTrx = array_sum(array_column($adminRows, 'lewat_jt_trx'));
        $lewatJtAdminCount = count(array_filter($adminRows, fn($r) => $r['lewat_jt_trx'] > 0));

        $totalBelumJt = array_sum(array_column($adminRows, 'belum_jt_total'));
        $totalTrx = array_sum(array_column($adminRows, 'trx_count'));
        $grandTotal = $totalTunai + $totalTagihan;
        $porsiPersen = $allTenantPendapatan > 0 ? round(($grandTotal / $allTenantPendapatan) * 100, 1) : 0;

        return [
            'kasirUsers' => $kasirUsers,
            'adminRows' => $adminRows,
            'weekLabels' => $weekLabels,
            'summary' => [
                'total_tunai' => $totalTunai,
                'tunai_trx' => $tunaiTrx,
                'tunai_admin_count' => $tunaiAdminCount,
                'total_tagihan' => $totalTagihan,
                'tagihan_trx' => $tagihanTrx,
                'tagihan_admin_count' => $tagihanAdminCount,
                'total_lewat_jt' => $totalLewatJt,
                'lewat_jt_trx' => $lewatJtTrx,
                'lewat_jt_admin_count' => $lewatJtAdminCount,
                'total_belum_jt' => $totalBelumJt,
                'total_trx' => $totalTrx,
                'grand_total' => $grandTotal,
                'all_tenant_pendapatan' => $allTenantPendapatan,
                'all_tenant_trx' => $allTenantTrx,
                'porsi_persen' => $porsiPersen,
                'month_short' => strtoupper($date->copy()->locale('id')->isoFormat('MMM')),
                'month_name' => $date->copy()->locale('id')->isoFormat('MMMM'),
                'period_range' => "1–{$daysInMonth} " . $date->copy()->locale('id')->isoFormat('MMMM YYYY'),
                'today_label' => Carbon::today()->locale('id')->isoFormat('D MMM YYYY'),
            ],
        ];
    }
}
