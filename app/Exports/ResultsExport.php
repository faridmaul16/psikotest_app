<?php

namespace App\Exports;

use App\Models\TestResult;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ResultsExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    private int $rowNumber = 0;

    public function __construct(private array $filters = []) {}

    public function title(): string
    {
        return 'Laporan Rekrutmen';
    }

    public function query()
    {
        return TestResult::query()
            ->with([
                'sessionCandidate.candidate',
                'sessionCandidate.session.package',
            ])
            ->when(
                $this->filters['session_id'] ?? null,
                fn($q, $id) => $q->whereHas(
                    'sessionCandidate',
                    fn($q2) => $q2->where('session_id', $id)
                )
            )
            ->when(
                $this->filters['recommendation'] ?? null,
                fn($q, $rec) => $q->where('recommendation', $rec)
            )
            ->when(
                isset($this->filters['passed']) && $this->filters['passed'] !== '',
                fn($q) => $q->where('is_passed', $this->filters['passed'] === '1')
            )
            ->orderByDesc('created_at');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kandidat',
            'Email',
            'No. HP',
            'Sesi Ujian',
            'Posisi',
            'Departemen',
            'Paket Tes',
            'Durasi Tes (menit)',
            'Nilai (%)',
            'Nilai Lulus (%)',
            'Status Kelulusan',
            'Rekomendasi',
            'Tanggal Tes',
            'Jam Selesai',
            'Durasi Pengerjaan (menit)',
            'Tab Switching',
            'Catatan HR',
            'Kekuatan',
            'Kelemahan',
        ];
    }

    public function map($result): array
    {
        $this->rowNumber++;
        $sc = $result->sessionCandidate;

        $recLabels = [
            'highly_recommended' => 'Sangat Direkomendasikan',
            'recommended'        => 'Direkomendasikan',
            'consider'           => 'Pertimbangkan',
            'not_recommended'    => 'Tidak Direkomendasikan',
        ];

        return [
            $this->rowNumber,
            $sc->candidate->name                            ?? '-',
            $sc->candidate->email                           ?? '-',
            $sc->candidate->phone                           ?? '-',
            $sc->session->session_name                      ?? '-',
            $sc->session->position_applied                  ?? '-',
            $sc->session->department                        ?? '-',
            $sc->session->package->name                     ?? '-',
            $sc->session->package->total_duration           ?? '-',
            number_format($result->percentage, 1),
            $sc->session->package->passing_score            ?? '-',
            $result->is_passed ? 'LULUS' : 'TIDAK LULUS',
            $recLabels[$result->recommendation]             ?? 'Belum Direview',
            $sc->completed_at?->format('d/m/Y')             ?? '-',
            $sc->completed_at?->format('H:i')               ?? '-',
            $sc->elapsed_minutes                            ?? '-',
            $sc->tab_switch_count,
            $result->hr_notes                               ?? '-',
            $result->strengths                              ?? '-',
            $result->weaknesses                             ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = 'T'; // 20 kolom

        // ── Judul ─────────────────────────────────────────────
        $sheet->insertNewRowBefore(1, 3);

        $sheet->setCellValue('A1', 'LAPORAN REKRUTMEN — PSIKOTES ONLINE');
        $sheet->setCellValue('A2', 'Dicetak pada: ' . now()->format('d M Y H:i'));
        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");

        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'color' => ['rgb' => '64748B']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->getRowDimension(2)->setRowHeight(18);

        // ── Header row (baris 4 setelah insert 3) ────────────
        $headerRow = 4;
        $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '3B82F6']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(24);
        $sheet->freezePane("A" . ($headerRow + 1));

        // ── Data rows ─────────────────────────────────────────
        $newLastRow = $sheet->getHighestRow();
        for ($row = $headerRow + 1; $row <= $newLastRow; $row++) {
            $bgColor = ($row % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            // Kolom L = Status Kelulusan
            $passVal = $sheet->getCell("L{$row}")->getValue();
            if ($passVal === 'LULUS') {
                $sheet->getStyle("L{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '065F46']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
                ]);
            } elseif ($passVal === 'TIDAK LULUS') {
                $sheet->getStyle("L{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '991B1B']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                ]);
            }

            // Kolom M = Rekomendasi
            $recVal = $sheet->getCell("M{$row}")->getValue();
            $recStyle = match (true) {
                str_contains((string)$recVal, 'Sangat')        => ['065F46', 'D1FAE5'],
                str_contains((string)$recVal, 'Direkomendasikan') => ['1D4ED8', 'DBEAFE'],
                str_contains((string)$recVal, 'Pertimbangkan') => ['92400E', 'FEF3C7'],
                str_contains((string)$recVal, 'Tidak')        => ['991B1B', 'FEE2E2'],
                default => null,
            };
            if ($recStyle) {
                $sheet->getStyle("M{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $recStyle[0]]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $recStyle[1]]],
                ]);
            }

            // Kolom J = Nilai (%) — highlight
            $nilaiVal = $sheet->getCell("J{$row}")->getValue();
            if (is_numeric($nilaiVal)) {
                $c = (float)$nilaiVal >= 60 ? '065F46' : '991B1B';
                $f = (float)$nilaiVal >= 60 ? 'D1FAE5' : 'FEE2E2';
                $sheet->getStyle("J{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $c]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $f]],
                ]);
            }
        }

        // Center align: No, numeric columns
        foreach (['A', 'I', 'J', 'K', 'N', 'O', 'P', 'Q'] as $col) {
            $sheet->getStyle("{$col}1:{$col}{$newLastRow}")
                  ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Wrap text pada kolom catatan panjang
        foreach (['R', 'S', 'T'] as $col) {
            $sheet->getStyle("{$col}5:{$col}{$newLastRow}")->getAlignment()->setWrapText(true);
            $sheet->getColumnDimension($col)->setWidth(28);
        }
    }
}
