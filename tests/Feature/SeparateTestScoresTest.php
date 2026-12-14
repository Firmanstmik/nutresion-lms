<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Question;
use App\Models\Result;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeparateTestScoresTest extends TestCase
{
    use RefreshDatabase;

    /** 4 knowledge items (A correct) + 2 attitude items (one positive, one negative). */
    private function courseWithMixedQuestions(string $type): Course
    {
        $course = Course::create(['title' => 'Gizi Seimbang']);

        for ($i = 1; $i <= 4; $i++) {
            Question::create([
                'course_id' => $course->id, 'question' => "PG {$i}", 'type' => $type,
                'format' => Question::FORMAT_MULTIPLE_CHOICE,
                'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd', 'correct_answer' => 'A',
            ]);
        }
        foreach ([Question::POLARITY_POSITIVE, Question::POLARITY_NEGATIVE] as $polarity) {
            Question::create([
                'course_id' => $course->id, 'question' => "Sikap {$polarity}", 'type' => $type,
                'format' => Question::FORMAT_LIKERT, 'polarity' => $polarity,
            ]);
        }

        return $course;
    }

    /** 3 of 4 knowledge items right (75); attitude 5 + (6-4)=2 → 7/10 (70). Old combined score would be 22/30 = 73. */
    private function answers(Course $course): array
    {
        $payload = [];
        $mc = $course->questions()->where('format', Question::FORMAT_MULTIPLE_CHOICE)->orderBy('id')->get();
        foreach ($mc as $n => $q) {
            $payload['question_'.$q->id] = $n < 3 ? 'A' : 'B';
        }
        $likert = $course->questions()->where('format', Question::FORMAT_LIKERT)->orderBy('id')->get();
        $payload['question_'.$likert[0]->id] = '5';
        $payload['question_'.$likert[1]->id] = '4';

        return $payload;
    }

    public function test_post_test_stores_knowledge_and_attitude_separately(): void
    {
        $student = User::factory()->create();
        $course = $this->courseWithMixedQuestions('post');

        $this->actingAs($student)->post("/courses/{$course->id}/test", $this->answers($course))->assertRedirect();

        $result = Result::firstOrFail();
        $this->assertSame(75, (int) $result->mc_score);
        $this->assertSame(70, (int) $result->likert_score);
        $this->assertSame(75, (int) $result->score, 'headline score must be the knowledge score, not a blend');
        $this->assertSame(75, $result->knowledgeScore());
        $this->assertSame(70, $result->attitudeScore());

        $this->actingAs($student)->get("/results/{$result->id}")
            ->assertOk()->assertSee('Nilai Pengetahuan')->assertSee('Nilai Sikap');
        $this->assertStringContainsString('pengetahuan 75, sikap 70', \App\Models\Notification::where('user_id', $student->id)->latest('id')->value('message') ?? '');
    }

    public function test_pre_test_stores_knowledge_and_attitude_separately(): void
    {
        $student = User::factory()->create();
        $course = $this->courseWithMixedQuestions('pre');

        $this->actingAs($student)->post("/courses/{$course->id}/pretest", $this->answers($course))
            ->assertSessionHas('success', fn ($m) => str_contains($m, 'pengetahuan 75, sikap 70'));

        $result = Result::firstOrFail();
        $this->assertSame([75, 75, 70], [(int) $result->score, (int) $result->mc_score, (int) $result->likert_score]);
    }

    /** Same weighting as docs/KODING.xlsx: 25 items, 4 points each, 13 right = 52/100. */
    public function test_result_detail_shows_points_per_knowledge_question(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $course = Course::create(['title' => 'Gizi Seimbang']);
        $payload = [];
        for ($i = 1; $i <= 25; $i++) {
            $q = Question::create([
                'course_id' => $course->id, 'question' => "PG {$i}", 'type' => 'post',
                'format' => Question::FORMAT_MULTIPLE_CHOICE,
                'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd', 'correct_answer' => 'A',
            ]);
            $payload['question_'.$q->id] = $i <= 13 ? 'A' : 'B';
        }

        $this->actingAs($student)->post("/courses/{$course->id}/test", $payload)->assertRedirect();
        $result = Result::firstOrFail();
        $this->assertSame(52, $result->knowledgeScore());

        foreach ([[$student, "/results/{$result->id}"], [$admin, "/admin/results/{$result->id}"]] as [$user, $url]) {
            $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
            $this->assertSame(13, substr_count($html, 'Skor: <strong>4 / 4</strong>'));
            $this->assertSame(12, substr_count($html, 'Skor: <strong>0 / 4</strong>'));
        }
    }

    public function test_admin_export_has_separate_columns(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();
        $course = Course::create(['title' => 'Gizi Seimbang']);
        Result::create(['user_id' => $student->id, 'course_id' => $course->id, 'score' => 75, 'mc_score' => 75, 'likert_score' => 70, 'type' => 'post']);

        $csv = $this->actingAs($admin)->get('/admin/results/export/post?format=csv')->assertOk()->streamedContent();
        $this->assertStringContainsString('"Nilai Pengetahuan","Nilai Sikap"', $csv);
        $this->assertStringContainsString(',75,70,', $csv);

        $this->actingAs($admin)->get('/admin/results')->assertOk()->assertSee('Pengetahuan')->assertSee('Sikap');
    }

    public function test_migration_replaces_blended_score_with_knowledge_score(): void
    {
        $student = User::factory()->create();
        $course = Course::create(['title' => 'Gizi Seimbang']);
        $blended = Result::create(['user_id' => $student->id, 'course_id' => $course->id, 'score' => 73, 'mc_score' => 75, 'likert_score' => 70, 'type' => 'pre']);
        $legacy = Result::create(['user_id' => $student->id, 'course_id' => $course->id, 'score' => 60, 'type' => 'post']);

        (require database_path('migrations/2026_12_07_000001_separate_knowledge_score_from_attitude.php'))->up();

        $this->assertSame(75, (int) $blended->fresh()->score);
        $this->assertSame(60, (int) $legacy->fresh()->score);
        $this->assertSame(60, $legacy->fresh()->knowledgeScore());
        $this->assertNull($legacy->fresh()->attitudeScore());
    }

    public function test_trend_chart_data_has_both_series_and_renders_on_results_page(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create(['name' => 'Maoza Ramadhani']);
        $course = Course::create(['title' => 'Gizi Seimbang']);
        Result::create(['user_id' => $student->id, 'course_id' => $course->id, 'score' => 40, 'mc_score' => 40, 'likert_score' => 66, 'type' => 'pre']);
        $this->travel(1)->minutes();
        Result::create(['user_id' => $student->id, 'course_id' => $course->id, 'score' => 90, 'mc_score' => 90, 'likert_score' => 80, 'type' => 'post']);

        $json = $this->actingAs($admin)->getJson('/admin/results/trend-data?school_id=all')->assertOk()->json();
        $this->assertSame(['pre', 'post'], array_column($json['points'], 'type'), 'oldest first');
        $this->assertSame([40, 90], array_column($json['points'], 'knowledge'));
        $this->assertSame([66, 80], array_column($json['points'], 'attitude'));
        $this->assertSame('Maoza · Pre', $json['points'][0]['label']);
        $this->assertSame(['total' => 2, 'avg' => 65, 'max' => 90, 'pass_rate' => 50, 'avg_attitude' => 73], $json['stats']);

        $this->actingAs($admin)->get('/admin/results')->assertOk()
            ->assertSee('vendor/apexcharts-4.7.0.min.js', false)
            ->assertSee('"knowledge":90', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/apexcharts', false)
            ->assertDontSee('cdn.tailwindcss.com', false);
    }
}
