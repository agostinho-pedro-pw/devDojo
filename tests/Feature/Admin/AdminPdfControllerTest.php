<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPdfControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_stream_each_administrative_pdf_list(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        foreach ([
            'academicYears.pdf',
            'users.pdf',
            'studentsByClass.pdf',
            'registrations.pdf',
            'gradeSheet.print',
            'schoolClasses.pdf',
            'courses.pdf',
            'classes.pdf',
            'payments.pdf',
            'rooms.pdf',
            'enrollments.pdf',
        ] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertHeader('content-type', 'application/pdf');
        }
    }
}
