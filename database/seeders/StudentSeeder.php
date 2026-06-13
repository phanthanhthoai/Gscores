<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use RuntimeException;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $path = storage_path('app/diem_thi_thpt_2024.csv');

        if (!file_exists($path)) {
            throw new RuntimeException("CSV file not found: {$path}");
        }

        if (Student::query()->exists()) {
            $this->command?->info('Students table already has data. Skipping CSV import.');

            return;
        }

        $file = fopen($path, 'r');
        if ($file === false) {
            throw new RuntimeException("Cannot open CSV file: {$path}");
        }

        $header = fgetcsv($file);
        if ($header === false) {
            throw new RuntimeException("CSV file is empty: {$path}");
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $count = 0;
        $batch = [];
        $batchSize = 1000;

        while (($row = fgetcsv($file)) !== false) {
            if (count(array_filter($row, fn ($value) => $value !== null && $value !== '')) === 0) {
                continue;
            }

            $record = array_combine($header, array_pad($row, count($header), null));
            if ($record === false || empty($record['sbd'])) {
                continue;
            }

            $batch[] = [
                'sbd' => $record['sbd'],
                'toan' => $this->score($record['toan'] ?? null),
                'ngu_van' => $this->score($record['ngu_van'] ?? null),
                'ngoai_ngu' => $this->score($record['ngoai_ngu'] ?? null),
                'vat_li' => $this->score($record['vat_li'] ?? null),
                'hoa_hoc' => $this->score($record['hoa_hoc'] ?? null),
                'sinh_hoc' => $this->score($record['sinh_hoc'] ?? null),
                'lich_su' => $this->score($record['lich_su'] ?? null),
                'dia_li' => $this->score($record['dia_li'] ?? null),
                'gdcd' => $this->score($record['gdcd'] ?? null),
                'ma_ngoai_ngu' => $record['ma_ngoai_ngu'] ?: null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= $batchSize) {
                Student::insert($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            Student::insert($batch);
        }

        fclose($file);

        $this->command?->info("Imported {$count} students from CSV.");
    }

    private function score(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }
}
