<?php

namespace App\Services\Subjects\Contracts;

interface SubjectInterface
{
    public function key(): string;

    public function name(): string;

    public function column(): string;

    /**
     * @return array{name: string, levels: array<string, int>}
     */
    public function getScoreStatistics(): array;
}
