<?php

namespace Tests\Feature;

use App\Models\Subject;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SubjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_only_returns_catalog_codes_with_letters(): void
    {
        $subject = Subject::factory()->make();

        $this->assertSame(Subject::CATALOG[$subject->name], $subject->code);
        $this->assertMatchesRegularExpression('/^\p{L}+$/u', $subject->code);
    }

    public function test_seeder_updates_by_name_and_normalizes_existing_codes_without_duplicates(): void
    {
        $programming = Subject::query()->create([
            'name' => 'Programação',
            'description' => 'Descrição existente.',
            'code' => 'INF-01',
        ]);
        $legacy = Subject::query()->create([
            'name' => 'Bioquímica',
            'description' => 'Disciplina existente.',
            'code' => 'ACL-02',
        ]);

        $this->seed(SubjectSeeder::class);
        $this->seed(SubjectSeeder::class);

        $this->assertSame($programming->id, Subject::query()->where('name', 'Programação')->value('id'));
        $this->assertSame('PRO', $programming->fresh()->code);
        $this->assertSame('Descrição existente.', $programming->fresh()->description);
        $this->assertSame('BIOQ', $legacy->fresh()->code);
        $this->assertSame(count(Subject::CATALOG) + 1, Subject::query()->count());

        $codes = Subject::query()->pluck('code')->all();
        $this->assertCount(count($codes), array_unique($codes));

        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/^\p{L}+$/u', $code);
        }
    }

    public function test_demo_seeder_generates_only_letter_subject_codes(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Subject::query()->pluck('code') as $code) {
            $this->assertMatchesRegularExpression('/^\p{L}+$/u', $code);
        }

        $this->assertSame('PRO', Subject::query()->where('name', 'Programação')->value('code'));
    }
}
