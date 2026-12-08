<?php

namespace App\Exports;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class AttendanceHistoryExport implements
    FromCollection,
    WithHeadings,
    WithCustomStartCell,
    ShouldAutoSize,
    WithTitle,
    WithEvents
{
    private const STATUS_LABELS = [
        'hadir' => 'Hadir',
        'izin' => 'Izin',
        'sakit' => 'Sakit',
        'tidak_hadir' => 'Tidak Hadir',
    ];

    private const VALIDATION_LABELS = [
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'menunggu' => 'Menunggu',
    ];

    private ?Collection $resolvedRows = null;

    public function __construct(
        private readonly string $search = '',
        private readonly string $status = '',
        private readonly string $statusValidasi = '',
        private readonly ?Collection $attendances = null,
    ) {
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function title(): string
    {
        return 'Riwayat Kehadiran';
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Ekstrakurikuler',
            'Tanggal Kehadiran',
            'Status Kehadiran',
            'Hasil Validasi',
            'Validator',
            'Waktu Validasi',
        ];
    }

    public function collection(): Collection
    {
        if ($this->resolvedRows !== null) {
            return $this->resolvedRows;
        }

        $records = $this->attendances ?? Attendance::with([
            'student.kelas',
            'extracurricular',
            'validatedBy',
        ])
            ->whereIn('status_validasi', ['disetujui', 'ditolak'])
            ->when($this->status !== '', function ($query) {
                $query->where('status', $this->status);
            })
            ->when($this->statusValidasi !== '', function ($query) {
                $query->where('status_validasi', $this->statusValidasi);
            })
            ->when($this->search !== '', function ($query) {
                $search = $this->search;
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('nama', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    })
                        ->orWhereHas('extracurricular', function ($ekskulQuery) use ($search) {
                            $ekskulQuery->where('nama_ekskul', 'like', "%{$search}%");
                        })
                        ->orWhereHas('validatedBy', function ($validatorQuery) use ($search) {
                            $validatorQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('validated_at', 'desc')
            ->get();

        $this->resolvedRows = $records->values()->map(function ($attendance, int $index) {
            return [
                $index + 1,
                $attendance->student->nis ?? '-',
                $attendance->student->nama ?? '-',
                $attendance->student?->kelas?->nama_kelas ?? '-',
                $attendance->extracurricular->nama_ekskul ?? '-',
                $attendance->tanggal
                    ? Carbon::parse($attendance->tanggal)->format('d-m-Y')
                    : '-',
                self::STATUS_LABELS[$attendance->status] ?? ucfirst((string) $attendance->status),
                self::VALIDATION_LABELS[$attendance->status_validasi] ?? ucfirst((string) $attendance->status_validasi),
                $attendance->validatedBy->name ?? '-',
                $attendance->validated_at
                    ? Carbon::parse($attendance->validated_at)->format('d-m-Y H:i')
                    : '-',
            ];
        });

        return $this->resolvedRows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = $this->collection()->count();
                $headerRow = 4;
                $lastRow = max($headerRow, $headerRow + $rowCount);

                // Judul & Informasi Laporan (Baris 1-3)
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue('A1', 'LAPORAN RIWAYAT KEHADIRAN EKSTRAKURIKULER — EKSKULIN');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 13,
                        'color' => ['rgb' => '294C6C'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(26);

                $filterParts = [];
                if ($this->status !== '') {
                    $filterParts[] = 'Kehadiran: ' . (self::STATUS_LABELS[$this->status] ?? $this->status);
                }
                if ($this->statusValidasi !== '') {
                    $filterParts[] = 'Validasi: ' . (self::VALIDATION_LABELS[$this->statusValidasi] ?? $this->statusValidasi);
                }
                if ($this->search !== '') {
                    $filterParts[] = 'Pencarian: "' . $this->search . '"';
                }
                $filterSummary = $filterParts !== [] ? implode(', ', $filterParts) : 'Semua Data';

                $sheet->mergeCells('A2:J2');
                $sheet->setCellValue(
                    'A2',
                    'Dicetak: ' . now()->format('d-m-Y H:i') . '   |   Total Data: ' . $rowCount . '   |   Filter: ' . $filterSummary
                );
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'color' => ['rgb' => '64748B'],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(19);
                $sheet->getRowDimension(3)->setRowHeight(8);

                // Styling Header Tabel (Baris 4)
                $sheet->getStyle("A{$headerRow}:J{$headerRow}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 11,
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
                ]);
                $sheet->getRowDimension($headerRow)->setRowHeight(25);

                // Border & Alignment untuk seluruh tabel
                $sheet->getStyle("A{$headerRow}:J{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CBDCE8'],
                        ],
                    ],
                ]);

                if ($rowCount > 0) {
                    $dataStart = $headerRow + 1;

                    // Alignment default per kolom
                    $sheet->getStyle("A{$dataStart}:J{$lastRow}")->applyFromArray([
                        'font' => [
                            'size' => 10.5,
                            'color' => ['rgb' => '1E3A54'],
                        ],
                        'alignment' => [
                            'vertical' => Alignment::VERTICAL_CENTER,
                        ],
                    ]);

                    foreach (['A', 'B', 'F', 'G', 'H', 'J'] as $centeredCol) {
                        $sheet->getStyle("{$centeredCol}{$dataStart}:{$centeredCol}{$lastRow}")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    }

                    foreach (['C', 'D', 'E', 'I'] as $leftCol) {
                        $sheet->getStyle("{$leftCol}{$dataStart}:{$leftCol}{$lastRow}")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    }

                    // Zebra striping + badge warna status kehadiran & validasi
                    for ($row = $dataStart; $row <= $lastRow; $row++) {
                        $sheet->getRowDimension($row)->setRowHeight(21);

                        if (($row - $dataStart) % 2 === 1) {
                            $sheet->getStyle("A{$row}:J{$row}")->getFill()
                                ->setFillType(Fill::FILL_SOLID)
                                ->getStartColor()->setRGB('F8FBFE');
                        }

                        $statusValue = (string) $sheet->getCell("G{$row}")->getValue();
                        $this->applyStatusBadgeStyle($sheet, "G{$row}", $statusValue);

                        $validationValue = (string) $sheet->getCell("H{$row}")->getValue();
                        $this->applyValidationBadgeStyle($sheet, "H{$row}", $validationValue);
                    }
                }

                // Freeze header & AutoFilter + Landscape Page Setup
                $sheet->freezePane('A5');
                $sheet->setAutoFilter("A{$headerRow}:J{$lastRow}");
                $sheet->getPageSetup()
                    ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                    ->setFitToWidth(1)
                    ->setFitToHeight(0);
                $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
            },
        ];
    }

    private function applyStatusBadgeStyle($sheet, string $cell, string $status): void
    {
        $palette = match ($status) {
            'Hadir' => ['bg' => 'E6F5EC', 'fg' => '16794C'],
            'Izin' => ['bg' => 'FEF3C7', 'fg' => 'A16207'],
            'Sakit' => ['bg' => 'E2EEF8', 'fg' => '245B84'],
            'Tidak Hadir' => ['bg' => 'FDECEC', 'fg' => 'C23B35'],
            default => null,
        };

        if ($palette === null) {
            return;
        }

        $sheet->getStyle($cell)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => $palette['fg']],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $palette['bg']],
            ],
        ]);
    }

    private function applyValidationBadgeStyle($sheet, string $cell, string $validation): void
    {
        $palette = match ($validation) {
            'Disetujui' => ['bg' => 'E6F5EC', 'fg' => '16794C'],
            'Ditolak' => ['bg' => 'FDECEC', 'fg' => 'C23B35'],
            default => null,
        };

        if ($palette === null) {
            return;
        }

        $sheet->getStyle($cell)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => $palette['fg']],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => $palette['bg']],
            ],
        ]);
    }
}

