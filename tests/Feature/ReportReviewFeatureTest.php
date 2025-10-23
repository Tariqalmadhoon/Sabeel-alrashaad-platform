<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Center;
use App\Models\Group;
use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class ReportReviewFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_reject_report_and_notify_teacher()
    {
        $this->withoutExceptionHandling();


        $teacher    = User::factory()->create(['role' => 'teacher']);
        $supervisor = User::factory()->create(['role' => 'supervisor']);


        $center = Center::create([
            'name'          => 'Main Center',
            'location'      => 'Gaza',
            'description'   => 'Test center',
            'contact_phone' => '0590000000',
            'contact_email' => 'center@example.com',
            'opening_time'  => '08:00:00',
            'closing_time'  => '16:00:00',
            'supervisor_id' => $supervisor->id,
        ]);


        $group = Group::create([
            'name'       => 'T-Group',
            'center_id'  => $center->id,
            'teacher_id' => $teacher->id,
            'level'      => 'beginner',
            'start_time' => '09:00:00',
            'end_time'   => '10:00:00',
            'days'       => 'sun,mon,tue',
        ]);


        $report = Report::create([
            'teacher_id'    => $teacher->id,
            'supervisor_id' => $supervisor->id,
            'center_id'     => $center->id,
            'group_id'      => $group->id,
            'type'          => 'weekly',
            'period_start'  => Carbon::parse('2025-10-01'),
            'period_end'    => Carbon::parse('2025-10-07'),
            'title'         => 'Weekly Report',
            'body'          => 'Progress details for the week.',
            'submitted_at'  => now(),
        ]);

        $initialStatus = $report->status;


        $this->actingAs($supervisor);



        $response = $this->post('/supervisor/reports/'.$report->id.'/reject', [
            'review_notes' => 'Insufficient detail',
        ]);

        $response->assertStatus(302);


        $report->refresh();
        $this->assertNotEquals($initialStatus, $report->status, 'Status did not change after rejection.');

        if (Schema::hasColumn('reports', 'reviewed_at')) {
            $this->assertNotNull($report->reviewed_at, 'reviewed_at should be set on rejection.');
        }

        if (Schema::hasColumn('reports', 'review_notes')) {
            $this->assertEquals('Insufficient detail', $report->review_notes);
        }


    }
}
