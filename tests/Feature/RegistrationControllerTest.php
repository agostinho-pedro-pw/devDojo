<?php

namespace Tests\Feature;

use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_student_id_is_read_only_and_saved_from_server_state(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(12, 0));

        $formResponse = $this->get(route('add-students'));

        $formResponse->assertOk()
            ->assertSee('name="studentId" class="form-control"', false)
            ->assertSee('readonly', false);

        $studentIdFound = preg_match(
            '/<input id="studentId" name="studentId" class="form-control"\s+value="(AL-\d{3}26)" readonly>/',
            $formResponse->getContent(),
            $studentIdMatch
        );
        $studentIdTokenFound = preg_match(
            '/name="studentIdToken" value="([0-9a-f-]+)"/',
            $formResponse->getContent(),
            $studentIdTokenMatch
        );

        $this->assertSame(1, $studentIdFound);
        $this->assertSame(1, $studentIdTokenFound);

        $this->post(route('registrations.store'), [
            'fullName' => 'Estudante Teste',
            'studentId' => 'AL-99926',
            'studentIdToken' => $studentIdTokenMatch[1],
        ])->assertRedirect(route('all-students'));

        $registration = Registration::firstOrFail();

        $this->assertSame($studentIdMatch[1], $registration->studentId);
        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'studentId' => $studentIdMatch[1],
        ]);
    }

    public function test_generates_another_student_id_when_preview_id_is_already_used(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(12, 0));

        $formResponse = $this->get(route('add-students'));

        $studentIdFound = preg_match(
            '/<input id="studentId" name="studentId" class="form-control"\s+value="(AL-\d{3}26)" readonly>/',
            $formResponse->getContent(),
            $studentIdMatch
        );
        $studentIdTokenFound = preg_match(
            '/name="studentIdToken" value="([0-9a-f-]+)"/',
            $formResponse->getContent(),
            $studentIdTokenMatch
        );

        $this->assertSame(1, $studentIdFound);
        $this->assertSame(1, $studentIdTokenFound);

        Registration::create(['studentId' => $studentIdMatch[1]]);

        $this->post(route('registrations.store'), [
            'fullName' => 'Estudante Teste',
            'studentId' => $studentIdMatch[1],
            'studentIdToken' => $studentIdTokenMatch[1],
        ])->assertRedirect(route('all-students'));

        $registrations = Registration::orderBy('id')->get();

        $this->assertSame(2, $registrations->count());
        $this->assertNotSame($registrations[0]->studentId, $registrations[1]->studentId);
        $this->assertMatchesRegularExpression('/\AAL-\d{3}26\z/', $registrations[1]->studentId);
    }
}
