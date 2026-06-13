<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\Subjects\SubjectFactory;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'sbd' => ['nullable', 'digits:8'],
        ]);

        $subjects = SubjectFactory::all();
        $report = array_map(
            fn ($subject): array => $subject->getScoreStatistics(),
            $subjects,
        );

        $student = null;
        if (!empty($validated['sbd'])) {
            $student = Student::where('sbd', $validated['sbd'])->first();
        }

        $topGroupAStudents = Student::select('sbd', 'toan', 'vat_li', 'hoa_hoc')
            ->selectRaw('(toan + vat_li + hoa_hoc) as group_a_total')
            ->whereNotNull('toan')
            ->whereNotNull('vat_li')
            ->whereNotNull('hoa_hoc')
            ->orderByDesc('group_a_total')
            ->limit(10)
            ->get();

        $chartData = [
            'labels' => array_column($report, 'name'),
            'datasets' => [
                ['label' => '>= 8', 'data' => array_column(array_column($report, 'levels'), '>= 8 points')],
                ['label' => '6 - 8', 'data' => array_column(array_column($report, 'levels'), '6 - 8 points')],
                ['label' => '4 - 6', 'data' => array_column(array_column($report, 'levels'), '4 - 6 points')],
                ['label' => '< 4', 'data' => array_column(array_column($report, 'levels'), '< 4 points')],
            ],
        ];

        return view('dashboard', [
            'student' => $student,
            'studentCount' => Student::count(),
            'subjects' => $subjects,
            'report' => $report,
            'topGroupAStudents' => $topGroupAStudents,
            'chartData' => $chartData,
        ]);
    }
}
