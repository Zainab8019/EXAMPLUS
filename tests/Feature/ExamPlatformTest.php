<?php

namespace Tests\Feature;

use App\Models\{Attempt, Exam, Groupe, Module, Question, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamPlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_student_cannot_access_admin(): void
    {
        $student = User::create(['name' => 'S', 'email' => 's@t.test', 'password' => 'Password@123', 'role' => 'student']);
        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_auto_grading_awards_points_only_for_exact_correct_choices(): void
    {
        $groupe = Groupe::create(['name' => 'G1']);
        $module = Module::create(['code' => 'M1', 'name' => 'Mod']);
        $teacher = User::create(['name' => 'T', 'email' => 't@t.test', 'password' => 'Password@123', 'role' => 'teacher']);
        $student = User::create(['name' => 'S', 'email' => 's@t.test', 'password' => 'Password@123', 'role' => 'student', 'groupe_id' => $groupe->id]);

        $q = Question::create(['module_id' => $module->id, 'teacher_id' => $teacher->id, 'type' => 'qcm', 'text' => 'Q', 'points' => 2]);
        $good = $q->choices()->create(['text' => 'A', 'is_correct' => true]);
        $q->choices()->create(['text' => 'B', 'is_correct' => false]);

        $exam = Exam::create(['module_id' => $module->id, 'groupe_id' => $groupe->id, 'teacher_id' => $teacher->id, 'title' => 'E',
            'starts_at' => now()->subHour(), 'ends_at' => now()->addHour(), 'duration_minutes' => 30, 'is_published' => true]);
        $exam->questions()->sync([$q->id => ['points' => 2]]);

        $attempt = Attempt::create(['exam_id' => $exam->id, 'user_id' => $student->id, 'started_at' => now(), 'deadline_at' => now()->addMinutes(30)]);
        $attempt->answers()->create(['question_id' => $q->id, 'choice_ids' => [$good->id]]);

        $attempt->submit(); // soumission + correction automatique

        $attempt->refresh();
        $this->assertSame('graded', $attempt->status);
        $this->assertEquals(2.0, (float) $attempt->score);
    }
}
