<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_returns_a_successful_response(): void
    {
        $this->seedStudents();

        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('G-Scores')
            ->assertSee('Báo cáo điểm')
            ->assertSee('Top 10 Khối A');
    }

    public function test_student_can_be_found_by_registration_number(): void
    {
        $this->seedStudents();

        $response = $this->get('/?sbd=01000001');

        $response
            ->assertStatus(200)
            ->assertSee('01000001')
            ->assertSee('8.4');
    }

    public function test_registration_number_must_be_eight_digits(): void
    {
        $response = $this->get('/?sbd=123');

        $response
            ->assertSessionHasErrors('sbd')
            ->assertRedirect();
    }

    private function seedStudents(): void
    {
        $defaults = [
            'ngu_van' => null,
            'ngoai_ngu' => null,
            'sinh_hoc' => null,
            'lich_su' => null,
            'dia_li' => null,
            'gdcd' => null,
            'ma_ngoai_ngu' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        Student::insert(array_map(fn (array $student): array => array_merge($defaults, $student), [
            [
                'sbd' => '01000001',
                'toan' => 8.4,
                'ngu_van' => 6.75,
                'ngoai_ngu' => 8,
                'vat_li' => 6,
                'hoa_hoc' => 5.25,
                'sinh_hoc' => 5,
            ],
            [
                'sbd' => '01000002',
                'toan' => 9,
                'vat_li' => 9,
                'hoa_hoc' => 9,
            ],
            [
                'sbd' => '01000003',
                'toan' => 3.5,
                'vat_li' => 4,
                'hoa_hoc' => 6,
            ],
        ]));
    }
}
