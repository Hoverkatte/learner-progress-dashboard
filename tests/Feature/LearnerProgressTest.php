<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\Learner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearnerProgressTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_loads_the_learner_progress_page(): void
    {
        $response = $this->get('/learner-progress');

        $response->assertStatus(200);
        $response->assertSee('Learner Progress');
    }

    /** @test */
    public function it_displays_learners_with_courses_and_progress(): void
    {
        $course = Course::factory()->create(['name' => 'Accounting']);
        $learner = Learner::factory()->create(['firstname' => 'Amahle', 'lastname' => 'Ndlovu']);

        Enrolment::factory()->create([
            'learner_id' => $learner->id,
            'course_id' => $course->id,
            'progress' => 45,
        ]);

        $response = $this->get('/learner-progress');

        $response->assertStatus(200);
        $response->assertSee('Amahle Ndlovu');
        $response->assertSee('Accounting');
        $response->assertSee('45%');
    }

    /** @test */
    public function it_filters_learners_by_course(): void
    {
        $courseA = Course::factory()->create(['name' => 'Course A']);
        $courseB = Course::factory()->create(['name' => 'Course B']);

        $learnerInA = Learner::factory()->create(['firstname' => 'Alice', 'lastname' => 'Alpha']);
        $learnerInB = Learner::factory()->create(['firstname' => 'Bob', 'lastname' => 'Beta']);

        Enrolment::factory()->create([
            'learner_id' => $learnerInA->id,
            'course_id' => $courseA->id,
            'progress' => 10,
        ]);

        Enrolment::factory()->create([
            'learner_id' => $learnerInB->id,
            'course_id' => $courseB->id,
            'progress' => 90,
        ]);

        $response = $this->get('/learner-progress?course_id=' . $courseA->id);

        $response->assertStatus(200);
        $response->assertSee('Alice Alpha');
        $response->assertDontSee('Bob Beta');
    }

    /** @test */
    public function it_sorts_by_progress_within_a_selected_course(): void
    {
        $course = Course::factory()->create(['name' => 'Sorting 101']);

        $low = Learner::factory()->create(['firstname' => 'Low', 'lastname' => 'Learner']);
        $high = Learner::factory()->create(['firstname' => 'High', 'lastname' => 'Learner']);

        Enrolment::factory()->create([
            'learner_id' => $low->id,
            'course_id' => $course->id,
            'progress' => 10,
        ]);

        Enrolment::factory()->create([
            'learner_id' => $high->id,
            'course_id' => $course->id,
            'progress' => 90,
        ]);

        $response = $this->get('/learner-progress?course_id=' . $course->id . '&sort=progress&dir=desc');

        $response->assertStatus(200);

        // High should appear before Low in the HTML
        $response->assertSeeInOrder([
            'High Learner',
            'Low Learner',
        ]);
    }

    /** @test */
    public function it_sorts_by_average_progress_when_no_course_is_selected(): void
    {
        $course1 = Course::factory()->create(['name' => 'Course 1']);
        $course2 = Course::factory()->create(['name' => 'Course 2']);

        $avgLow = Learner::factory()->create(['firstname' => 'AvgLow', 'lastname' => 'User']);
        $avgHigh = Learner::factory()->create(['firstname' => 'AvgHigh', 'lastname' => 'User']);

        // AvgLow: (0 + 20) / 2 = 10
        Enrolment::factory()->create(['learner_id' => $avgLow->id, 'course_id' => $course1->id, 'progress' => 0]);
        Enrolment::factory()->create(['learner_id' => $avgLow->id, 'course_id' => $course2->id, 'progress' => 20]);

        // AvgHigh: (80 + 100) / 2 = 90
        Enrolment::factory()->create(['learner_id' => $avgHigh->id, 'course_id' => $course1->id, 'progress' => 80]);
        Enrolment::factory()->create(['learner_id' => $avgHigh->id, 'course_id' => $course2->id, 'progress' => 100]);

        $response = $this->get('/learner-progress?sort=progress&dir=desc');

        $response->assertStatus(200);

        $response->assertSeeInOrder([
            'AvgHigh User',
            'AvgLow User',
        ]);
    }
}
