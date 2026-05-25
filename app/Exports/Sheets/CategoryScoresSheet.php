<?php

namespace App\Exports\Sheets;

use App\Models\TestSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class CategoryScoresSheet implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithTitle
{
    private int $rowNumber = 0;
    private array $categoryKeys = [];

    public function __construct(private TestSession $session)
    {
        // Ambil semua kode kategori dari sections paket
        $this->categoryKeys = $session->package
            ->sections
            ->map(fn($s) => [
                'code' => $s->category->code,
                'name' => $s->category->name,
            ])
            ->toArray();
    }

    public function title(): string
    {
        return 'Skor Per Kategori';
    }

    public function collection()
    {
        return $this->session
            ->candidates()
            ->where('status', 'completed')
            ->with(['candidate', 'result'])
            ->orderByDesc(
                \App\Models\TestResult::select('percentage')
                    ->whereColumn('session_candidate_id', 'session_candidates.id')
                    ->limit(1)
            )
            ->get();
    }

    public function headings(): array
    {
        $base = ['No', 'Nama', 'Email', 'Total Nilai (%)'];

        // Kolom dinamis per kategori
        foreach ($this->categoryKeys as $cat) {
            $base[] = $cat['name'] . ' (%)';
            $base[] = $cat['name'] . ' (Skor)';
        }

        $base[] = 'Lulus';
        $base[] = 'Rekomendasi';

        return $base;
    }

    public function map($sc): array
    {
        $this->rowNumber++;

        $row = [
            $this->rowNumber,
            $sc->candidate->name,
            $sc->candidate->email,
            $sc->result ? number_format($sc->result->percentage, 1) : '-',
        ];

        // Skor per kategori
        $categoryScores = $sc->result?->category_scores ?? [];
        foreach ($this->categoryKeys as $cat) {
            $data = $categoryScores[$cat['code']] ?? null;
            $row[] = $data ? number_format($data['percentage'], 1) : '-';
            $row[] = $data ? "{$data['score']}/{$data['max_score']}" : '-';
        }

        $recLabels = [
            'highly_recommended' => 'Sangat Direkomendasikan',
            'recommended'        => 'Direkomendasikan',
            'consider'           => 'Pertimbangkan',
            'not_recommended'    => 'Tidak Direkomendasikan',
        ];

        $row[] = $sc->result ? ($sc->result->is_passed ? 'LULUS' : 'TIDAK LULUS') : '-';
        $row[] = $sc->result ? ($recLabels[$sc->result->recommendation] ?? '-') : '-';

        return $row;
    }

    public function styles(Worksheet $sheet): void
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();

        // Header
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '3B82F6']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->freezePane('A2');

        // Data rows
        for ($row = 2; $row <= $lastRow; $row++) {
            $bgColor = ($row % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            // Kolom total nilai (D) — bold
            $totalVal = $sheet->getCell("D{$row}")->getValue();
            if (is_numeric($totalVal)) {
                $color = (float)$totalVal >= 60 ? '065F46' : '991B1B';
                $fillC = (float)$totalVal >= 60 ? 'D1FAE5' : 'FEE2E2';
                $sheet->getStyle("D{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => $color]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $fillC]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
            }
        }

        // Center align numeric/percentage columns
        $sheet->getStyle("A1:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("D1:{$lastCol}{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }
}
