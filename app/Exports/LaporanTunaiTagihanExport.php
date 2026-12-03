<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class LaporanTunaiTagihanExport implements FromArray, WithStyles, WithTitle, WithColumnWidths
{
    protected array $adminRows;
    protected array $summary;
    protected string $tanggal;
    protected string $metode;

    public function __construct(array $adminRows, array $summary, string $tanggal, string $metode)
    {
        $this->adminRows = $adminRows;
        $this->summary = $summary;
        $this->tanggal = $tanggal;
        $this->metode = $metode;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 30,
            'C' => 14,
            'D' => 20,
            'E' => 20,
            'F' => 20,
            'G' => 20,
            'H' => 22,
        ];
    }

    public function array(): array
    {
        $rows = [];
        $rows[] = [];
        $rows[] = ['LAPORAN PENDAPATAN TUNAI & TAGIHAN (PER USER)'];
        $metodeLabel = $this->metode === 'semua' ? 'Semua (Tunai & Tagihan)' : $this->metode;
        $rows[] = ['Periode: ' . Carbon::parse($this->tanggal)->locale('id')->isoFormat('MMMM YYYY') . ' | Metode: ' . $metodeLabel];
        $rows[] = [];
        $rows[] = ['No', 'Admin / User', 'Trx', 'Tunai', 'Tagihan', 'Lewat JT', 'Belum JT', 'Total'];

        $no = 1;
        foreach ($this->adminRows as $row) {
            $rows[] = [
                $no++,
                $row['name'],
                $row['trx_count'],
                $this->formatRp($row['tunai_total']),
                $this->formatRp($row['tagihan_total']),
                $this->formatRp($row['lewat_jt_total']),
                $this->formatRp($row['belum_jt_total']),
                $this->formatRp($row['total']),
            ];
        }

        $rows[] = [
            '',
            'TOTAL',
            $this->summary['total_trx'] ?? 0,
            $this->formatRp($this->summary['total_tunai'] ?? 0),
            $this->formatRp($this->summary['total_tagihan'] ?? 0),
            $this->formatRp($this->summary['total_lewat_jt'] ?? 0),
            $this->formatRp($this->summary['total_belum_jt'] ?? 0),
            $this->formatRp($this->summary['grand_total'] ?? 0),
        ];

        $rows[] = [];
        $rows[] = ['Dicetak pada: ' . Carbon::now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm:ss') . ' WIB'];

        return $rows;
    }

    private function formatRp(float $value): string
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }

    public function styles(Worksheet $sheet)
    {
        $dataCount = count($this->adminRows);
        $headerRow = 5;
        $totalRow = $headerRow + 1 + $dataCount;
        $footerRow = $totalRow + 2;

        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells('A3:H3');
        $sheet->mergeCells('A' . $footerRow . ':H' . $footerRow);

        return [
            2 => [
                'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0D6EFD']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
            3 => [
                'font' => ['italic' => true, 'size' => 11, 'color' => ['rgb' => '6C757D']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            5 => [
                'font' => ['bold' => true, 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8F9FA']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
            $totalRow => [
                'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => '0D6EFD']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E7F1FF']],
            ],
            $footerRow => [
                'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '6C757D']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ],
        ];
    }

    public function title(): string
    {
        return 'Tunai & Tagihan';
    }
}
