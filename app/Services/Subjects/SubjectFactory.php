<?php

namespace App\Services\Subjects;

use App\Services\Subjects\Contracts\SubjectInterface;

class SubjectFactory
{
    /**
     * @return array<int, SubjectInterface>
     */
    public static function all(): array
    {
        return [
            new MathSubject(),
            new GenericSubject('literature', 'Ngữ văn', 'ngu_van'),
            new GenericSubject('foreign_language', 'Ngoại ngữ', 'ngoai_ngu'),
            new PhysicsSubject(),
            new ChemistrySubject(),
            new GenericSubject('biology', 'Sinh học', 'sinh_hoc'),
            new GenericSubject('history', 'Lịch sử', 'lich_su'),
            new GenericSubject('geography', 'Địa lí', 'dia_li'),
            new GenericSubject('civic_education', 'GDCD', 'gdcd'),
        ];
    }

    /**
     * @return array<int, SubjectInterface>
     */
    public static function groupA(): array
    {
        return [
            new MathSubject(),
            new PhysicsSubject(),
            new ChemistrySubject(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function levels(): array
    {
        return [
            'excellent' => '>= 8',
            'good' => '>= 6 and < 8',
            'average' => '>= 4 and < 6',
            'low' => '< 4',
        ];
    }
}
