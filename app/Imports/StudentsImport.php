<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    private int $importedCount = 0;

    private int $skippedCount = 0;

    private array $errors = [];

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            $this->errors[] = 'File Excel tidak berisi data siswa. Pastikan baris data diisi mulai baris ke-2.';

            return;
        }

        $firstRowKeys = array_map(
            static fn ($key) => (string) $key,
            array_keys($rows->first()->toArray())
        );

        $hasNis = in_array('nis', $firstRowKeys, true);
        $hasNama = in_array('nama_siswa', $firstRowKeys, true) || in_array('nama', $firstRowKeys, true);
        $hasKelas = in_array('nama_kelas', $firstRowKeys, true);
        $hasAngkatan = in_array('angkatan', $firstRowKeys, true);

        if (!$hasNis || !$hasNama || !$hasKelas || !$hasAngkatan) {
            $this->errors[] = 'Header kolom Excel tidak sesuai template. Pastikan menggunakan kolom: NIS, Nama Siswa, Nama Kelas, dan Angkatan.';

            return;
        }

        $existingNis = Student::pluck('nis')
            ->map(fn ($nis) => mb_strtolower(trim((string) $nis)))
            ->flip()
            ->all();

        $allClasses = SchoolClass::all();
        $classesByNameAndAngkatan = [];
        $classesByName = [];

        foreach ($allClasses as $schoolClass) {
            $nameKey = $this->normalizeTextKey($schoolClass->nama_kelas);
            $angkatanKey = $this->normalizeAngkatan($schoolClass->angkatan);

            $classesByName[$nameKey][] = $schoolClass;
            $classesByNameAndAngkatan[$nameKey . '|' . $angkatanKey] = $schoolClass;
        }

        $seenNisInFile = [];
        $validRowsToInsert = [];

        foreach ($rows as $index => $row) {
            $excelRow = (int) $index + 2;

            $nis = $this->normalizeCellValue($row['nis'] ?? null);
            $nama = $this->normalizeCellValue($row['nama_siswa'] ?? ($row['nama'] ?? null));
            $namaKelas = $this->normalizeCellValue($row['nama_kelas'] ?? null);
            $angkatan = $this->normalizeAngkatan($row['angkatan'] ?? null);

            // Lewati baris kosong di akhir file Excel
            if ($nis === '' && $nama === '' && $namaKelas === '' && $angkatan === '') {
                continue;
            }

            $rowErrors = [];

            if ($nis === '') {
                $rowErrors[] = 'NIS wajib diisi';
            }

            if ($nama === '') {
                $rowErrors[] = 'Nama siswa wajib diisi';
            }

            if ($namaKelas === '') {
                $rowErrors[] = 'Nama kelas wajib diisi';
            }

            if ($angkatan === '') {
                $rowErrors[] = 'Angkatan wajib diisi';
            }

            $nisKey = mb_strtolower($nis);
            if ($nis !== '') {
                if (isset($existingNis[$nisKey])) {
                    $rowErrors[] = "NIS '{$nis}' sudah terdaftar di database";
                } elseif (isset($seenNisInFile[$nisKey])) {
                    $rowErrors[] = "NIS '{$nis}' duplikat dengan baris {$seenNisInFile[$nisKey]} pada file Excel";
                }
            }

            $matchedClass = null;
            if ($namaKelas !== '') {
                $classNameKey = $this->normalizeTextKey($namaKelas);

                if (!isset($classesByName[$classNameKey])) {
                    $rowErrors[] = "Nama kelas '{$namaKelas}' tidak ditemukan di data kelas";
                } elseif ($angkatan !== '') {
                    $compositeKey = $classNameKey . '|' . $angkatan;

                    if (!isset($classesByNameAndAngkatan[$compositeKey])) {
                        $availableAngkatans = collect($classesByName[$classNameKey])
                            ->pluck('angkatan')
                            ->unique()
                            ->implode(', ');

                        $rowErrors[] = "Angkatan '{$angkatan}' tidak sesuai untuk kelas '{$namaKelas}' (angkatan tersedia: {$availableAngkatans})";
                    } else {
                        $matchedClass = $classesByNameAndAngkatan[$compositeKey];
                    }
                }
            }

            if ($rowErrors !== [] || $matchedClass === null) {
                $this->skippedCount++;
                $this->errors[] = "Baris {$excelRow}: " . implode('; ', $rowErrors) . '.';

                continue;
            }

            $seenNisInFile[$nisKey] = $excelRow;

            $validRowsToInsert[] = [
                'nis' => $nis,
                'nama' => $nama,
                'id_kelas' => $matchedClass->id,
                'id_wali_kelas' => $matchedClass->wali_kelas_id,
            ];
        }

        if ($validRowsToInsert === [] && $this->errors === []) {
            $this->errors[] = 'Tidak ada data siswa yang dapat diimpor dari file Excel.';

            return;
        }

        if ($validRowsToInsert !== []) {
            DB::transaction(function () use ($validRowsToInsert) {
                foreach ($validRowsToInsert as $studentData) {
                    Student::create($studentData);
                }
            });

            $this->importedCount = count($validRowsToInsert);
        }
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    public function getSkippedCount(): int
    {
        return $this->skippedCount;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    private function normalizeCellValue(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_float($value) && floor($value) === $value) {
            return (string) (int) $value;
        }

        return trim((string) $value);
    }

    private function normalizeAngkatan(mixed $value): string
    {
        return $this->normalizeCellValue($value);
    }

    private function normalizeTextKey(string $value): string
    {
        $collapsed = preg_replace('/\s+/', ' ', trim($value)) ?? trim($value);

        return mb_strtolower($collapsed);
    }
}
