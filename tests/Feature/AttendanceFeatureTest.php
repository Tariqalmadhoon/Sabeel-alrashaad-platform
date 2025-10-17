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
    $this->withoutExceptionHandling(); // احذفها بعد ما يمرّ التست

    // 1) المستخدمون
    $teacher    = \App\Models\User::factory()->create(['role' => 'teacher']);
    $student    = \App\Models\User::factory()->create(['role' => 'student']);
    $supervisor = \App\Models\User::factory()->create(['role' => 'supervisor']);

    // 2) مركز مكتمل الحقول المطلوبة
    $center = \App\Models\Center::create([
        'name'          => 'Main Center',
        'location'      => 'Gaza',
        'description'   => 'Test center',
        'contact_phone' => '0590000000',
        'contact_email' => 'center@example.com',
        'opening_time'  => '08:00:00',
        'closing_time'  => '16:00:00',
        'supervisor_id' => $supervisor->id,
        // لا تمرّر user_id طالما غير موجود في سكيمة testing
    ]);

    // 3) مجموعة — مرّر كل الحقول الإلزامية في جدول groups
    $group = \App\Models\Group::create([
        'name'       => 'T-Group',
        'center_id'  => $center->id,
        'teacher_id' => $teacher->id,
        'level'      => 'beginner',         // ✅ حل مشكلة "level"
        'start_time' => '09:00:00',         // إن كان NOT NULL
        'end_time'   => '10:00:00',         // إن كان NOT NULL
        'days'       => 'sun,mon,tue',      // إن كان NOT NULL (نص عادي)
    ]);

    // 4) إلحاق الطالب بالمجموعة (Pivot: enrollments[group_id, student_id])
$group->students()->attach($student->id, [
    'enrollment_date' => now()->toDateString(),
    'status'          => 'active', // أو قيّم نظامك: active/pending... إن كان NOT NULL
]);
    // 5) دخول كمعلم
    $this->actingAs($teacher); // استخدم guard 'teacher' لو عندك

    $payload = [
        'group_id'   => $group->id,
        'student_id' => $student->id,
        'date'       => now()->toDateString(),
        'status'     => 'present', // القيم المسموحة عندك: present/absent/excused
        'notes'      => 'in class',
    ];

    // 6) الإدخال الأول
    $resp1 = $this->post(route('teacher.attendances.store'), $payload);
    $resp1->assertSessionHasNoErrors();
    $resp1->assertStatus(302);

    $this->assertDatabaseHas('attendances', [
        'student_id' => $student->id,
        'group_id'   => $group->id,
        'date'       => now()->toDateString(),
        'status'     => 'present',
    ]);

    // 7) الإدخال الثاني لنفس (student, group, date) — لا يتضاعف (updateOrCreate)
    $resp2 = $this->post(route('teacher.attendances.store'), $payload);

    $count = \App\Models\Attendance::where([
        'student_id' => $student->id,
        'group_id'   => $group->id,
        'date'       => now()->toDateString(),
    ])->count();

    $this->assertEquals(1, $count, 'Attendance duplicated, expected single record only.');
}



}
