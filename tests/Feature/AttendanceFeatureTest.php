<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Group;
use App\Models\Center;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AttendanceFeatureTest extends TestCase
{
    use RefreshDatabase;

public function test_cannot_duplicate_attendance_for_same_student_in_same_day()
{

    $teacher    = \App\Models\User::factory()->create(['role' => 'teacher']);
    $student    = \App\Models\User::factory()->create(['role' => 'student']);
    $supervisor = \App\Models\User::factory()->create(['role' => 'supervisor']);

    $center = \App\Models\Center::create([
        'name'          => 'Main Center',
        'location'      => 'Gaza',
        'description'   => 'Test center',
        'contact_phone' => '0590000000',
        'contact_email' => 'center@example.com',
        'opening_time'  => '08:00:00',
        'closing_time'  => '16:00:00',
        'supervisor_id' => $supervisor->id,
    ]);

    $group = \App\Models\Group::create([
        'name'       => 'T-Group',
        'center_id'  => $center->id,
        'teacher_id' => $teacher->id,
        'level'      => 'beginner',
        'start_time' => '09:00:00',
        'end_time'   => '10:00:00',
        'days'       => 'sun,mon,tue',
    ]);

$group->students()->attach($student->id, [
    'enrollment_date' => now()->toDateString(),
    'status'          => 'active',
]);
    $this->actingAs($teacher);

    $payload = [
        'group_id'   => $group->id,
        'student_id' => $student->id,
        'date'       => now()->toDateString(),
        'status'     => 'present',
        'notes'      => 'in class',
    ];

    $resp1 = $this->post(route('teacher.attendances.store'), $payload);
    $resp1->assertSessionHasNoErrors();
    $resp1->assertStatus(302);

    $this->assertDatabaseHas('attendances', [
        'student_id' => $student->id,
        'group_id'   => $group->id,
        'date'       => now()->toDateString(),
        'status'     => 'present',
    ]);

    $resp2 = $this->post(route('teacher.attendances.store'), $payload);

    $count = \App\Models\Attendance::where([
        'student_id' => $student->id,
        'group_id'   => $group->id,
        'date'       => now()->toDateString(),
    ])->count();

    $this->assertEquals(1, $count, 'Attendance duplicated, expected single record only.');
}



}
