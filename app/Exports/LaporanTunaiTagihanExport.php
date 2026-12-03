<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanTunaiTagihanExport implements FromArray, WithStyles, WithTitle, WithColumnWidths, WithStrictNullComparison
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
            'B' => 32,
            'C' => 13,
            'D' => 18,
            'E' => 18,
            'F' => 18,
            'G' => 18,
            'H' => 20,
        ];
    }

    public function array(): array
    {
        $metodeLabel = $this->metode === 'semua' ? 'Semua (Tunai & Tagihan)' : $this->metode;
        $periodeLabel = Carbon::parse($this->tanggal)->locale('id')->isoFormat('MMMM YYYY');

        $rows = [];
        $rows[] = ['LAPORAN PENDAPATAN TUNAI & TAGIHAN (PER USER)']; // Row 1
        $rows[] = ["Periode: {$periodeLabel}  |  Metode: {$metodeLabel}"]; // Row 2
        $rows[] = ['']; // Row 3 (spacer)
        $rows[] = ['No', 'Admin / User', 'Jumlah Trx', 'Tunai', 'Tagihan', 'Lewat JT', 'Belum JT', 'Total']; // Row 4

        $no = 1;
        foreach ($this->adminRows as $row) {
            $rows[] = [
                $no++,
                $row['name'],
                (int) $row['trx_count'],
                (float) $row['tunai_total'],
                (float) $row['tagihan_total'],
                (float) $row['lewat_jt_total'],
                (float) $row['belum_jt_total'],
                (float) $row['total'],
            ];
        }

        // Total Row
        $rows[] = [
            '',
            'TOTAL',
            (int) ($this->summary['total_trx'] ?? 0),
            (float) ($this->summary['total_tunai'] ?? 0),
            (float) ($this->summary['total_tagihan'] ?? 0),
            (float) ($this->summary['total_lewat_jt'] ?? 0),
            (float) ($this->summary['total_belum_jt'] ?? 0),
            (float) ($this->summary['grand_total'] ?? 0),
        ];

        $rows[] = ['']; // Spacer
        $rows[] = ['Dicetak pada: ' . Carbon::now()->locale('id')->isoFormat('D MMMM YYYY, HH:mm:ss') . ' WIB'];

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $dataCount = count($this->adminRows);
        $headerRow = 4;
        $firstDataRow = 5;
        $lastDataRow = $firstDataRow + max($dataCount - 1, 0);
        $totalRow = $firstDataRow + $dataCount;
        $footerRow = $totalRow + 2;

        // Merge banner & footer rows
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        $sheet->mergeCells("A{$footerRow}:H{$footerRow}");

        // Row heights
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(3)->setRowHeight(8);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);
        $sheet->getRowDimension($totalRow)->setRowHeight(24);

        // Title Banner (Row 1)
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Subtitle Banner (Row 2)
        $sheet->getStyle('A2:H2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 10, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EFF6FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BFDBFE']],
            ],
        ]);

        // Table Header (Row 4)
        $sheet->getStyle("A{$headerRow}:H{$headerRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E293B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '334155']],
            ],
        ]);

        // Data Rows
        if ($dataCount > 0) {
            for ($r = $firstDataRow; $r <= $lastDataRow; $r++) {
                $sheet->getRowDimension($r)->setRowHeight(20);
                if ($r % 2 === 0) {
                    $sheet->getStyle("A{$r}:H{$r}")->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('F8FAFC');
                }
            }

            $sheet->getStyle("A{$firstDataRow}:H{$lastDataRow}")->applyFromArray([
                'font' => ['size' => 10, 'color' => ['rgb' => '1E293B']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                ],
            ]);

            $sheet->getStyle("A{$firstDataRow}:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$firstDataRow}:B{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
            $sheet->getStyle("C{$firstDataRow}:C{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("D{$firstDataRow}:H{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Highlight Total column (H) & Lewat JT (F)
            $sheet->getStyle("F{$firstDataRow}:F{$lastDataRow}")->getFont()->getColor()->setRGB('B91C1C');
            $sheet->getStyle("H{$firstDataRow}:H{$lastDataRow}")->getFont()->setBold(true);
        }

        // Total Row
        $sheet->getStyle("A{$totalRow}:H{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10.5, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '93C5FD']],
                'top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '3B82F6']],
                'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '3B82F6']],
            ],
        ]);
        $sheet->getStyle("B{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle("C{$totalRow}:H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Number formatting for Trx (col C) and Currency (cols D:H)
        $sheet->getStyle("C{$firstDataRow}:C{$totalRow}")
            ->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("D{$firstDataRow}:H{$totalRow}")
            ->getNumberFormat()->setFormatCode('"Rp "#,##0');

        // Footer timestamp
        $sheet->getStyle("A{$footerRow}:H{$footerRow}")->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        return [];
    }

    public function title(): string
    {
        return 'Tunai & Tagihan';
    }
}
