<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Reimbursement;
use App\Models\Absensi;
use App\Models\User;
use App\Models\Ekspedisi;
use App\Models\PendaftaranTenant;
use App\Models\TagihanPembayaran;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->query('bulan') ? intval($request->query('bulan')) : Carbon::now()->month;
        $selectedYear = $request->query('tahun') ? intval($request->query('tahun')) : Carbon::now()->year;
        $currentMonth = Carbon::create($selectedYear, $selectedMonth, 1);

        // 1. Total Pendapatan & Transaksi Bulan Ini (Menggunakan PendapatanBersih)
        $kodeTenant = auth()->user()->KodeTenant;

        $totalPendapatan = Transaksi::whereMonth('Tanggal', $currentMonth->month)
            ->whereYear('Tanggal', $currentMonth->year)
            ->where('KodeTenant', $kodeTenant)
            ->sum('PendapatanBersih');

        $totalTransaksi = Transaksi::whereMonth('Tanggal', $currentMonth->month)
            ->whereYear('Tanggal', $currentMonth->year)
            ->where('KodeTenant', $kodeTenant)
            ->count();


        $avgTransaksiPerHari = $totalTransaksi > 0 ? round($totalTransaksi / $currentMonth->daysInMonth, 1) : 0;
        $reimbursementPending = Reimbursement::where('Status', 'Menunggu')
            ->where('KodeTenant', $kodeTenant)
            ->count();


        // 5. Kehadiran Hari Ini
        $today = Carbon::today();
        $kehadiranHariIni = Absensi::whereDate('Tanggal', $today)
            ->where('Status', 'H')
            ->where('KodeTenant', $kodeTenant)
            ->count();
        $totalKaryawan = User::where('role', '!=', 'Admin')
            ->where('KodeTenant', $kodeTenant)
            ->count();

        $persentaseHadir = $totalKaryawan > 0 ? round(($kehadiranHariIni / $totalKaryawan) * 100, 1) : 0;

        $expeditionNames = Ekspedisi::pluck('NamaEkspedisi', 'id')->toArray();

        // 6. Pendapatan per Ekspedisi per bulan (TAMPILKAN SEMUA)
        $ekspedisiPerBulanData = [];
        for ($bln = 1; $bln <= 12; $bln++) {
            $expData = Transaksi::select('Ekspedisi', DB::raw('SUM(PendapatanBersih) as total'))
                ->whereMonth('Tanggal', $bln)
                ->whereYear('Tanggal', $selectedYear)
                ->where('KodeTenant', $kodeTenant)
                ->groupBy('Ekspedisi')
                ->orderBy('total', 'desc')
                ->get();


            $ekspedisiPerBulanData[$bln] = [
                'labels' => $expData->pluck('Ekspedisi')->map(fn($exp) => $expeditionNames[$exp] ?? 'Ekspedisi ' . $exp)->toArray(),
                'values' => $expData->pluck('total')->toArray()
            ];
        }

        // 6b. Pendapatan per User per bulan (SEMUA User, tanpa limit)
        $userPerBulanData = [];
        for ($bln = 1; $bln <= 12; $bln++) {
            $userData = Transaksi::with('userCreate')->select('UserCreate', DB::raw('SUM(PendapatanBersih) as total'))
                ->whereMonth('Tanggal', $bln)
                ->whereYear('Tanggal', $selectedYear)
                ->where('KodeTenant', $kodeTenant)
                ->whereNotNull('UserCreate')
                ->groupBy('UserCreate')
                ->orderBy('total', 'desc')
                ->get();

            $userPerBulanData[$bln] = [
                'labels' => $userData->pluck('userCreate.name')->map(fn($n) => $n ?: 'Tidak Diketahui')->toArray(),
                'values' => $userData->pluck('total')->toArray()
            ];
        }


        // 6c. Pendapatan per Divisi per bulan (SEMUA Divisi, tanpa limit)
        $divisiPerBulanData = [];
        for ($bln = 1; $bln <= 12; $bln++) {
            $divisiData = Transaksi::with('getDivisi')->select('Divisi', DB::raw('SUM(PendapatanBersih) as total'))
                ->whereMonth('Tanggal', $bln)
                ->whereYear('Tanggal', $selectedYear)
                ->where('KodeTenant', $kodeTenant)
                ->whereNotNull('Divisi')
                ->groupBy('Divisi')
                ->orderBy('total', 'desc')
                ->get();

            $divisiPerBulanData[$bln] = [
                'labels' => $divisiData->pluck('getDivisi.Nama')->map(fn($n) => $n ?: 'Tanpa Divisi')->toArray(),
                'values' => $divisiData->pluck('total')->toArray()
            ];
        }


        // 7. Status Reimbursement
        $reimbursementStatus = [
            Reimbursement::where('Status', 'Menunggu')->where('KodeTenant', $kodeTenant)->count(),
            Reimbursement::where('Status', 'Dibayar')->where('KodeTenant', $kodeTenant)->count(),
            Reimbursement::where('Status', 'Ditolak')->where('KodeTenant', $kodeTenant)->count(),
        ];

        // 8. Tren Pendapatan 7 Hari Terakhir
        $trendLabels = [];
        $trendData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trendLabels[] = $date->isoFormat('ddd');
            $trendData[] = Transaksi::where('KodeTenant', $kodeTenant)->whereDate('Tanggal', $date)->sum('PendapatanBersih');
        }

        // 9. Statistik Kehadiran Minggu Ini
        $attendanceHadir = [];
        $attendanceIzin = [];
        for ($i = 0; $i < 5; $i++) {
            $date = Carbon::today()->startOfWeek()->addDays($i);
            $attendanceHadir[] = Absensi::where('KodeTenant', $kodeTenant)->whereDate('Tanggal', $date)->where('Status', 'H')->count();
            $attendanceIzin[] = Absensi::where('KodeTenant', $kodeTenant)->whereDate('Tanggal', $date)->whereIn('Status', ['I', 'S'])->count();
        }

        // 10 & 11. Data Terbaru
        $transaksiTerbaru = Transaksi::with('ekspedisi')
            ->where('KodeTenant', $kodeTenant)
            ->orderBy('Tanggal', 'desc')
            ->limit(5)
            ->get();
        $reimbursementTerbaru = Reimbursement::where('KodeTenant', $kodeTenant)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Dropdown Options
        $availableMonths = [];
        for ($m = 1; $m <= 12; $m++) {
            $availableMonths[$m] = Carbon::create()->month($m)->isoFormat('MMMM');
        }

        $minYear = Transaksi::where('KodeTenant', $kodeTenant)->min(DB::raw('YEAR(Tanggal)')) ?? Carbon::now()->year;

        $availableYears = range($minYear, Carbon::now()->year);

        $selectedBulan = $selectedMonth;

        return view('dashboard', compact(
            'totalPendapatan',
            'totalTransaksi',
            'avgTransaksiPerHari',
            'reimbursementPending',
            'kehadiranHariIni',
            'totalKaryawan',
            'persentaseHadir',
            'ekspedisiPerBulanData',
            'userPerBulanData',
            'divisiPerBulanData',
            'reimbursementStatus',
            'trendLabels',
            'trendData',
            'attendanceHadir',
            'attendanceIzin',
            'transaksiTerbaru',
            'reimbursementTerbaru',
            'selectedMonth',
            'selectedYear',
            'availableMonths',
            'availableYears',
            'selectedBulan'
        ));
    }
    public function IndexTenant()
    {
        $Now = Carbon::now();

        // 1. Total Tenant
        $TotalTenant = Tenant::count();
        $TenantAktif = Tenant::where('StatusSubscription', 'Aktif')->count();
        $TenantExpired = Tenant::where('StatusSubscription', 'Expired')->count();
        $TenantNonaktif = Tenant::where('StatusSubscription', 'Nonaktif')->count();

        // 2. Pendapatan
        $TotalPendapatan = TagihanPembayaran::where('StatusPembayaran', 'Lunas')->sum('JumlahTagihan');
        $PendapatanBulanIni = TagihanPembayaran::where('StatusPembayaran', 'Lunas')
            ->whereYear('TanggalPembayaran', $Now->year)
            ->whereMonth('TanggalPembayaran', $Now->month)
            ->sum('JumlahTagihan');

        $LastMonth = $Now->copy()->subMonth();
        $PendapatanBulanLalu = TagihanPembayaran::where('StatusPembayaran', 'Lunas')
            ->whereYear('TanggalPembayaran', $LastMonth->year)
            ->whereMonth('TanggalPembayaran', $LastMonth->month)
            ->sum('JumlahTagihan');
        $GrowthPendapatan = $PendapatanBulanLalu > 0
            ? round((($PendapatanBulanIni - $PendapatanBulanLalu) / $PendapatanBulanLalu) * 100, 1)
            : ($PendapatanBulanIni > 0 ? 100.0 : 0.0);

        // 3. Tagihan
        $TotalTagihanBelumBayar = TagihanPembayaran::where('StatusPembayaran', 'Belum Bayar')->count();
        $NominalBelumBayar = TagihanPembayaran::whereIn('StatusPembayaran', ['Belum Bayar', 'Terlambat'])->sum('JumlahTagihan');
        $TotalTagihanTerlambat = TagihanPembayaran::where('StatusPembayaran', 'Terlambat')->count();

        // 4. Pendaftaran Pending
        $PendaftaranPending = PendaftaranTenant::where('Status', 'N/A')->count();
        $PendaftaranHariIni = PendaftaranTenant::whereDate('created_at', $Now->toDateString())->count();

        // 5. Subscription Akan Habis (7 hari)
        $SubscriptionAkanHabis = Tenant::where('StatusSubscription', 'Aktif')
            ->whereBetween('TanggalAkhirSubscription', [$Now, $Now->copy()->addDays(7)])
            ->count();

        // 6. Pertumbuhan Tenant & Pendapatan SaaS (6 bulan terakhir)
        $PertumbuhanTenant = [];
        $Pendapatan6Bulan = [];
        for ($Index = 5; $Index >= 0; $Index--) {
            $Month = $Now->copy()->subMonths($Index);
            $Count = Tenant::whereYear('created_at', $Month->year)
                ->whereMonth('created_at', $Month->month)
                ->count();
            $Rev = (float) TagihanPembayaran::where('StatusPembayaran', 'Lunas')
                ->whereYear('TanggalPembayaran', $Month->year)
                ->whereMonth('TanggalPembayaran', $Month->month)
                ->sum('JumlahTagihan');

            $PertumbuhanTenant[] = [
                'Month' => $Month->format('M Y'),
                'Count' => $Count,
            ];
            $Pendapatan6Bulan[] = [
                'Month' => $Month->format('M Y'),
                'Total' => $Rev,
            ];
        }

        // 7. Top 5 Tenant by Revenue, beserta KodeTenant
        $TopTenant = TagihanPembayaran::select('KodeTenant', DB::raw('SUM(JumlahTagihan) as TotalRevenue'))
            ->where('StatusPembayaran', 'Lunas')
            ->groupBy('KodeTenant')
            ->orderBy('TotalRevenue', 'desc')
            ->limit(5)
            ->with(['Tenant' => function ($q) {
                $q->select('id', 'Kode', 'Nama', 'StatusSubscription');
            }])
            ->get()
            ->map(function ($tp) {
                return [
                    'TenantId' => $tp->Tenant ? $tp->Tenant->id : null,
                    'KodeTenant' => $tp->Tenant ? $tp->Tenant->Kode : $tp->KodeTenant,
                    'NamaTenant' => $tp->Tenant ? $tp->Tenant->Nama : null,
                    'StatusSubscription' => $tp->Tenant ? $tp->Tenant->StatusSubscription : null,
                    'TotalRevenue' => $tp->TotalRevenue,
                ];
            });

        // 8. Tenant Akan Habis (<= 7 hari) atau Expired
        $TenantExpiringList = Tenant::where(function ($q) use ($Now) {
                $q->where('StatusSubscription', 'Expired')
                    ->orWhere(function ($q2) use ($Now) {
                        $q2->where('StatusSubscription', 'Aktif')
                            ->whereNotNull('TanggalAkhirSubscription')
                            ->where('TanggalAkhirSubscription', '<=', $Now->copy()->addDays(7));
                    });
            })
            ->orderBy('TanggalAkhirSubscription', 'asc')
            ->limit(8)
            ->get(['id', 'Kode', 'Nama', 'StatusSubscription', 'TanggalAkhirSubscription'])
            ->map(function ($t) {
                return [
                    'id' => $t->id,
                    'Kode' => $t->Kode,
                    'Nama' => $t->Nama,
                    'StatusSubscription' => $t->StatusSubscription,
                    'TanggalAkhirSubscription' => $t->TanggalAkhirSubscription
                        ? Carbon::parse($t->TanggalAkhirSubscription)->format('d M Y')
                        : '-',
                    'RemainingDays' => $t->GetRemainingDays(),
                ];
            });

        // 9. Tagihan Perlu Tindak Lanjut (Belum Bayar / Terlambat / Menunggu Verifikasi)
        $TagihanPendingList = TagihanPembayaran::with(['Tenant:id,Kode,Nama', 'getTenant:id,Kode,Nama'])
            ->whereIn('StatusPembayaran', ['Belum Bayar', 'Terlambat', 'Menunggu Verifikasi'])
            ->orderByRaw("FIELD(StatusPembayaran, 'Terlambat', 'Menunggu Verifikasi', 'Belum Bayar')")
            ->orderBy('TanggalJatuhTempo', 'asc')
            ->limit(8)
            ->get(['id', 'NomorTagihan', 'KodeTenant', 'TenantId', 'JumlahTagihan', 'TanggalJatuhTempo', 'StatusPembayaran'])
            ->map(function ($tp) {
                $tenantModel = $tp->Tenant ?? $tp->getTenant;
                return [
                    'id' => $tp->id,
                    'NomorTagihan' => $tp->NomorTagihan,
                    'NamaTenant' => $tenantModel ? $tenantModel->Nama : ($tp->KodeTenant ?? 'N/A'),
                    'KodeTenant' => $tenantModel ? $tenantModel->Kode : $tp->KodeTenant,
                    'JumlahTagihan' => $tp->JumlahTagihan,
                    'TanggalJatuhTempo' => $tp->TanggalJatuhTempo
                        ? $tp->TanggalJatuhTempo->format('d M Y')
                        : '-',
                    'StatusPembayaran' => $tp->StatusPembayaran,
                ];
            });

        // 10. Pendaftaran Tenant Terbaru (prioritas Pending)
        $PendaftaranTerbaru = PendaftaranTenant::with('getPaket:id,NamaPaket')
            ->orderByRaw("CASE WHEN Status = 'N/A' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get(['id', 'Kode', 'Nama', 'NamaPIC', 'Paket', 'Status', 'PaymentStatus', 'created_at'])
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'Kode' => $p->Kode,
                    'Nama' => $p->Nama,
                    'NamaPIC' => $p->NamaPIC,
                    'NamaPaket' => $p->getPaket ? $p->getPaket->NamaPaket : '-',
                    'Status' => $p->Status,
                    'PaymentStatus' => $p->PaymentStatus ?? 'PENDING',
                    'Tanggal' => $p->created_at ? $p->created_at->format('d M Y') : '-',
                ];
            });

        // ✅ GROUP SEMUA VARIABEL KE DALAM ARRAY $Data AGAR COCOK DENGAN VIEW
        $Data = [
            'TotalTenant' => $TotalTenant,
            'TenantAktif' => $TenantAktif,
            'TenantExpired' => $TenantExpired,
            'TenantNonaktif' => $TenantNonaktif,
            'TotalPendapatan' => $TotalPendapatan,
            'PendapatanBulanIni' => $PendapatanBulanIni,
            'PendapatanBulanLalu' => $PendapatanBulanLalu,
            'GrowthPendapatan' => $GrowthPendapatan,
            'TotalTagihanBelumBayar' => $TotalTagihanBelumBayar,
            'NominalBelumBayar' => $NominalBelumBayar,
            'TotalTagihanTerlambat' => $TotalTagihanTerlambat,
            'PendaftaranPending' => $PendaftaranPending,
            'PendaftaranHariIni' => $PendaftaranHariIni,
            'SubscriptionAkanHabis' => $SubscriptionAkanHabis,
            'PertumbuhanTenant' => $PertumbuhanTenant,
            'Pendapatan6Bulan' => $Pendapatan6Bulan,
            'TopTenant' => $TopTenant,
            'TenantExpiringList' => $TenantExpiringList,
            'TagihanPendingList' => $TagihanPendingList,
            'PendaftaranTerbaru' => $PendaftaranTerbaru,
        ];

        return view('dashboard-manajemen-tenant', compact('Data'));
    }
}
