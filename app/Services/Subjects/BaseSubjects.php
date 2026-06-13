<?php

namespace App\Services\Subjects;

use App\Models\Student;
use App\Services\Subjects\Contracts\SubjectInterface;

class BaseSubjects implements SubjectInterface
{
    public function __construct(
        private readonly string $key,
        private readonly string $name,
        private readonly string $column,
    ) {
    }

    public function key(): string
    {
        return $this->key;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function column(): string
    {
        return $this->column;
    }

    public function getScoreStatistics(): array
    {
        $column = $this->column();

        return [
            'name' => $this->name(),
            'levels' => [
                '>= 8 points' => Student::where($column, '>=', 8)->count(),
                '6 - 8 points' => Student::where($column, '>=', 6)->where($column, '<', 8)->count(),
                '4 - 6 points' => Student::where($column, '>=', 4)->where($column, '<', 6)->count(),
                '< 4 points' => Student::whereNotNull($column)->where($column, '<', 4)->count(),
            ],
        ];
    }
}
