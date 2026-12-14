<?php

namespace App\Exports;

use App\Models\SchoolClass;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentTemplateExport implements FromArray, WithColumnFormatting, ShouldAutoSize, WithStyles, WithTitle
{
    public function title(): string
    {
        return 'Template Import Siswa';
    }

    public function array(): array
    {
        $headers = [
            'NIS',
            'Nama Siswa',
            'Nama Kelas',
            'Angkatan',
        ];

        $sampleClasses = SchoolClass::orderBy('angkatan')
            ->orderBy('nama_kelas')
            ->take(2)
            ->get();

        if ($sampleClasses->count() >= 2) {
            $first = $sampleClasses[0];
            $second = $sampleClasses[1];

            return [
                $headers,
                ['12345', 'Andi', $first->nama_kelas, (string) $first->angkatan],
                ['12346', 'Budi', $second->nama_kelas, (string) $second->angkatan],
            ];
        }

        if ($sampleClasses->count() === 1) {
            $first = $sampleClasses[0];

            return [
                $headers,
                ['12345', 'Andi', $first->nama_kelas, (string) $first->angkatan],
                ['12346', 'Budi', $first->nama_kelas, (string) $first->angkatan],
            ];
        }

        return [
            $headers,
            ['12345', 'Andi', 'XI PPLG 1', '2026'],
            ['12346', 'Budi', 'XI PPLG 2', '2026'],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getRowDimension(1)->setRowHeight(24);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(3)->setRowHeight(20);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '294C6C'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
            'A1:D3' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBDCE8'],
                    ],
                ],
            ],
        ];
    }
}
