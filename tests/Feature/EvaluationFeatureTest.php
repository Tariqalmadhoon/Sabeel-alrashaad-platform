<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EvaluationFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */

   public function teacher_can_store_evaluation()
{
    $teacher = \App\Models\User::factory()->create(['role' => 'teacher']);
    $student = \App\Models\User::factory()->create(['role' => 'student']);

    $this->actingAs($teacher);

    $payload = [
        'student_id'   => $student->id,
        'type'         => 'daily',
        'tajweed'      => 95,
        'memorization' => 97,
        'revision'     => 94,
        'attendance'   => 1,
        'notes'        => 'Excellent progress',
        'date'         => now()->toDateString(),
    ];

    $response = $this->post(route('teacher.evaluations.store'), $payload);



    $response->assertSessionHasNoErrors();
    $response->assertStatus(302);

    $this->assertDatabaseHas('evaluations', [
        'student_id'   => $student->id,
        'teacher_id'   => $teacher->id,
        'type'         => 'daily',
        'tajweed'      => 95,
        'memorization' => 97,
        'revision'     => 94,
        'attendance'   => 1,
        'notes'        => 'Excellent progress',
        'date'         => now()->toDateString(),
    ]);
}

public function evaluation_requires_mandatory_fields()
{
    $teacher = \App\Models\User::factory()->create(['role' => 'teacher']);
    $this->actingAs($teacher);

    $response = $this->post(route('teacher.evaluations.store'), []);

    // طابق المطلوب فعلاً في الكنترولر
    $response->assertSessionHasErrors([
        'student_id',
        'tajweed',
        'memorization',
        'revision',
        'attendance',
        'date',
    ]);
}
}
