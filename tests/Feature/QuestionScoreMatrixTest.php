<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Question;
use App\Models\School;
use App\Models\User;
use App\Services\QuestionScoreMatrix;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class QuestionScoreMatrixTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private User $budi;

    private User $ani;

    /** 15 knowledge items and 2 attitude items (the second negative) per test. */
    protected function setUp(): void
    {
        parent::setUp();
        $this->course = Course::create(['title' => 'Gizi Seimbang']);
        foreach (['pre', 'post'] as $type) {
            for ($i = 1; $i <= 15; $i++) {
                Question::create([
                    'course_id' => $this->course->id, 'question' => "Soal <{$type}> & {$i}", 'type' => $type,
                    'format' => Question::FORMAT_MULTIPLE_CHOICE,
                    'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd', 'correct_answer' => 'A',
                ]);
            }
            foreach ([Question::POLARITY_POSITIVE, Question::POLARITY_NEGATIVE] as $polarity) {
                Question::create([
                    'course_id' => $this->course->id, 'question' => "Sikap {$polarity}", 'type' => $type,
                    'format' => Question::FORMAT_LIKERT, 'polarity' => $polarity,
                ]);
            }
        }

        $this->budi = User::factory()->create(['name' => 'Budi Santoso']);
        $this->ani = User::factory()->create(['name' => 'ani lestari']);
        // Budi finishes first, and Ani never takes the post test.
        $this->submit($this->budi, 'pre', 9);
        $this->submit($this->budi, 'post', 12);
        $this->submit($this->ani, 'pre', 3);
    }

    private function submit(User $user, string $type, int $correct): void
    {
        $payload = [];
        $questions = Question::where('type', $type)->orderBy('id')->get();
        foreach ($questions->filter->isMultipleChoice()->values() as $i => $q) {
            $payload['question_'.$q->id] = $i < $correct ? 'A' : 'B';
        }
        foreach ($questions->filter->isLikert() as $q) {
            $payload['question_'.$q->id] = '4';
        }
        $this->actingAs($user)->post("/courses/{$this->course->id}/".($type === 'pre' ? 'pretest' : 'test'), $payload)->assertRedirect();
    }

    public function test_scores_per_question_add_up_and_rows_pair_by_student(): void
    {
        $tables = app(QuestionScoreMatrix::class)->build($this->course->id, 'all');

        foreach ($tables as $table) {
            $this->assertSame(['ani lestari', 'Budi Santoso'], array_map(fn ($r) => $r['student']->name, $table['rows']));
        }

        $budi = $tables['pre']['rows'][1];
        $mc = $tables['pre']['mc']->map(fn ($q) => $budi['scores'][$q->id]);
        $this->assertEqualsWithDelta(100 / 15, $mc[8], 0.0001);
        $this->assertSame(0, $mc[9]);
        $this->assertEqualsWithDelta(60, $mc->sum(), 0.0001);
        $this->assertSame([60, 'CUKUP', 6, 60], [$budi['mc_percent'], $budi['category'], $budi['likert_total'], $budi['likert_percent']]);
        $this->assertSame([4, 2], $tables['pre']['likert']->map(fn ($q) => $budi['scores'][$q->id])->all());

        $this->assertSame('BAIK', $tables['post']['rows'][1]['category']);
        $ani = $tables['post']['rows'][0];
        $this->assertSame([[], null, null], [$ani['scores'], $ani['mc_total'], $ani['category']]);
        $this->assertSame(2, $tables['pre']['correct'][$tables['pre']['mc'][0]->id]);
    }

    public function test_category_cut_offs_match_the_workbook(): void
    {
        $this->assertSame(['KURANG', 'CUKUP', 'CUKUP', 'BAIK'], array_map([QuestionScoreMatrix::class, 'category'], [55, 56, 74, 75]));
    }

    public function test_admin_page_filters_and_is_closed_to_students(): void
    {
        $admin = User::factory()->admin()->create();
        $school = School::create(['name' => 'SMA 1']);
        $this->ani->update(['school_id' => $school->id]);

        $this->actingAs($admin)->get('/admin/results')->assertOk()->assertSee('Skor per Soal');
        $this->actingAs($admin)->get('/admin/results/questions')->assertOk()
            ->assertSee('6,67')->assertSee('Budi Santoso')->assertSee('CUKUP');
        // The layout's notification menu also prints student names, so look at the table only.
        $html = $this->actingAs($admin)->get('/admin/results/questions?type=post&school_id='.$school->id)->assertOk()->getContent();
        $table = substr($html, strpos($html, '<table class="qs-table">'), strpos($html, '</table>') - strpos($html, '<table class="qs-table">'));
        $this->assertStringContainsString('ani lestari', $table);
        $this->assertStringNotContainsString('Budi Santoso', $table);
        if ($copy = getenv('HTML_OUT')) {
            file_put_contents($copy, $this->actingAs($admin)->get('/admin/results/questions')->getContent());
        }

        $response = $this->actingAs($this->budi)->get('/admin/results/questions');
        $this->assertNotSame(200, $response->getStatusCode());
    }

    public function test_excel_has_numeric_scores_for_both_tests(): void
    {
        $content = $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/results/questions?format=xlsx')->assertOk()->getContent();
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        file_put_contents($path, $content);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path));
        $workbook = $zip->getFromName('xl/workbook.xml');
        foreach (['Pre Test', 'Post Test', 'Daftar Soal'] as $name) {
            $this->assertStringContainsString('name="'.$name.'"', $workbook);
        }
        $sheet = simplexml_load_string($zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        if ($copy = getenv('XLSX_OUT')) {
            copy($path, $copy);
        }
        unlink($path);

        $this->assertNotFalse($sheet);
        $this->assertEqualsWithDelta(100 / 15, (float) $sheet->sheetData->row[2]->c[3]->v, 0.0001);
    }
}
