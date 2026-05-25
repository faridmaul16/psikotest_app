<?php

namespace App\Exports\Sheets;

use App\Models\TestSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class SessionSummarySheet implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    private int $rowNumber = 0;

    public function __construct(private TestSession $session) {}

    public function title(): string
    {
        return 'Ringkasan Kandidat';
    }

    public function collection()
    {
        return $this->session
            ->candidates()
            ->with([
                'candidate',
                'result',
                'answers',
            ])
            ->orderByDesc('completed_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Email',
            'No. HP',
            'Status',
            'Waktu Mulai',
            'Waktu Selesai',
            'Durasi (menit)',
            'Total Soal',
            'Soal Dijawab',
            'Jawaban Benar',
            'Nilai (%)',
            'Kelulusan',
            'Rekomendasi',
            'Tab Switch',
            'IP Address',
            'Catatan HR',
            'Kekuatan',
            'Kelemahan',
        ];
    }

    public function map($sc): array
    {
        $this->rowNumber++;

        $statusLabels = [
            'invited'      => 'Diundang',
            'confirmed'    => 'Konfirmasi',
            'in_progress'  => 'Sedang Mengerjakan',
            'completed'    => 'Selesai',
            'absent'       => 'Tidak Hadir',
            'disqualified' => 'Diskualifikasi',
        ];

        $recLabels = [
            'highly_recommended' => 'Sangat Direkomendasikan',
            'recommended'        => 'Direkomendasikan',
            'consider'           => 'Pertimbangkan',
            'not_recommended'    => 'Tidak Direkomendasikan',
        ];

        $totalQuestions  = $this->session->package->total_questions ?? 0;
        $answeredCount   = $sc->answers->count();
        $correctCount    = $sc->answers->where('is_correct', true)->count();

        return [
            $this->rowNumber,
            $sc->candidate->name                ?? '-',
            $sc->candidate->email               ?? '-',
            $sc->candidate->phone               ?? '-',
            $statusLabels[$sc->status]          ?? $sc->status,
            $sc->started_at?->format('d/m/Y H:i')   ?? '-',
            $sc->completed_at?->format('d/m/Y H:i')  ?? '-',
            $sc->elapsed_minutes                ?? '-',
            $totalQuestions,
            $answeredCount,
            $correctCount,
            $sc->result ? number_format($sc->result->percentage, 1) : '-',
            $sc->result ? ($sc->result->is_passed ? 'LULUS' : 'TIDAK LULUS') : '-',
            $sc->result ? ($recLabels[$sc->result->recommendation] ?? 'Belum Direview') : '-',
            $sc->tab_switch_count,
            $sc->ip_address ?? '-',
            $sc->result?->hr_notes   ?? '-',
            $sc->result?->strengths  ?? '-',
            $sc->result?->weaknesses ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $lastRow    = $sheet->getHighestRow();
        $lastColumn = 'S'; // kolom ke-19

        // ── Info sesi di baris atas ──────────────────────────
        $sheet->insertNewRowBefore(1, 5);

        $sheet->setCellValue('A1', 'LAPORAN HASIL PSIKOTES');
        $sheet->setCellValue('A2', 'Sesi');
        $sheet->setCellValue('B2', $this->session->session_name);
        $sheet->setCellValue('A3', 'Posisi');
        $sheet->setCellValue('B3', $this->session->position_applied . ' — ' . $this->session->department);
        $sheet->setCellValue('A4', 'Jadwal');
        $sheet->setCellValue('B4', $this->session->start_datetime->format('d M Y H:i') . ' s/d ' . $this->session->end_datetime->format('d M Y H:i'));
        $sheet->setCellValue('A5', 'Dicetak');
        $sheet->setCellValue('B5', now()->format('d M Y H:i'));

        // Merge title
        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Info rows style
        $sheet->getStyle('A2:A5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '1E3A8A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
        ]);
        $sheet->getStyle('A2:B5')->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);

        // ── Header row (baris 6 setelah insert) ──────────────
        $headerRow = 6;
        $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '3B82F6']]],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(22);

        // Freeze panes
        $sheet->freezePane("A" . ($headerRow + 1));

        // ── Data rows ─────────────────────────────────────────
        $newLastRow = $sheet->getHighestRow();
        for ($row = $headerRow + 1; $row <= $newLastRow; $row++) {
            // Alternate row color
            $bgColor = ($row % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
            $sheet->getStyle("A{$row}:{$lastColumn}{$row}")->applyFromArray([
                'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            // Kolom M = Kelulusan (LULUS/TIDAK LULUS)
            $passVal = $sheet->getCell("M{$row}")->getValue();
            if ($passVal === 'LULUS') {
                $sheet->getStyle("M{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '065F46']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D1FAE5']],
                ]);
            } elseif ($passVal === 'TIDAK LULUS') {
                $sheet->getStyle("M{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '991B1B']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEE2E2']],
                ]);
            }

            // Kolom N = Rekomendasi
            $recVal = $sheet->getCell("N{$row}")->getValue();
            $recColor = match (true) {
                str_contains((string)$recVal, 'Sangat')  => ['font' => '065F46', 'fill' => 'D1FAE5'],
                str_contains((string)$recVal, 'Direkomendasikan') => ['font' => '1D4ED8', 'fill' => 'DBEAFE'],
                str_contains((string)$recVal, 'Pertimbangkan')   => ['font' => '92400E', 'fill' => 'FEF3C7'],
                str_contains((string)$recVal, 'Tidak')  => ['font' => '991B1B', 'fill' => 'FEE2E2'],
                default => null,
            };
            if ($recColor) {
                $sheet->getStyle("N{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $recColor['font']]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $recColor['fill']]],
                ]);
            }

            // Kolom L = Nilai — center align + bold
            $sheet->getStyle("L{$row}")->applyFromArray([
                'font'      => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
        }

        // Center align kolom No, durasi, angka
        foreach (['A', 'H', 'I', 'J', 'K', 'L', 'O'] as $col) {
            $sheet->getStyle("{$col}7:{$col}{$newLastRow}")->getAlignment()
                  ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Wrap text untuk kolom catatan panjang
        foreach (['Q', 'R', 'S'] as $col) {
            $sheet->getStyle("{$col}7:{$col}{$newLastRow}")->getAlignment()->setWrapText(true);
            $sheet->getColumnDimension($col)->setWidth(30);
        }
    }
}
