<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Registration;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_route_returns_a_downloadable_pdf(): void
    {
        $registration = Registration::create([
            'fullName' => 'Maria dos Santos',
            'studentId' => 'AL-11226',
        ]);

        $response = $this->get(route('registrations.report', $registration));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'ficha-AL-11226.pdf',
            $response->headers->get('content-disposition')
        );
    }

    public function test_report_route_generates_a_pdf_without_a_room(): void
    {
        $course = Course::create([
            'courseCode' => 'CRS-001',
            'courseName' => 'Informática',
        ]);
        $schoolClass = SchoolClass::create([
            'className' => '10.ª A',
            'course_id' => $course->id,
            'period' => 'manha',
            'room_id' => null,
        ]);
        $registration = Registration::create([
            'fullName' => 'João Manuel',
            'studentId' => 'AL-11227',
            'courseId' => $course->id,
            'schoolClassId' => $schoolClass->id,
        ]);

        $response = $this->get(route('registrations.report', $registration));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_report_route_returns_404_for_an_unknown_registration(): void
    {
        $response = $this->get('/registrations/999999/report');

        $response->assertNotFound();
    }
}
