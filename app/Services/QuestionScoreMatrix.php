<?php

namespace App\Services;

use App\Models\Question;
use App\Models\Result;
use App\Models\ResultAnswer;
use Illuminate\Support\Collection;

/**
 * Student x question score table (the "Hasil" sheet of the research coding workbook).
 *
 * Knowledge items share 100 points equally; attitude items keep their raw 1-5 points.
 * The pre and post tables list the same students in the same order, so rows can be paired.
 */
class QuestionScoreMatrix
{
    public const TYPES = ['pre' => 'Pre Test', 'post' => 'Post Test'];

    /**
     * @return array<string, array{mc: Collection, likert: Collection, rows: array<int, array<string, mixed>>, averages: array<int, float|null>, correct: array<int, int>}>
     */
    public function build(int $courseId, ?string $schoolId): array
    {
        $results = Result::query()
            ->with(['user.school', 'answers.question'])
            ->where('course_id', $courseId)
            ->whereHas('user', function ($q) use ($schoolId) {
                if ($schoolId === 'null') {
                    $q->whereNull('school_id');
                } elseif ($schoolId !== null && $schoolId !== '' && $schoolId !== 'all') {
                    $q->where('school_id', $schoolId);
                }
            })
            ->orderBy('id')
            ->get();

        $students = $results->pluck('user')->unique('id')
            ->sortBy(fn ($u) => [mb_strtolower(trim((string) $u->name)), $u->id])
            ->values();

        $tables = [];
        foreach (array_keys(self::TYPES) as $type) {
            $questions = Question::where('course_id', $courseId)->where('type', $type)->orderBy('id')->get();
            $byUser = $results->filter(fn ($r) => ($r->type ?: 'post') === $type)->keyBy('user_id');

            $rows = $students->map(fn ($u) => ['student' => $u] + $this->row($byUser->get($u->id)))->all();

            $averages = [];
            $correct = [];
            foreach ($questions as $q) {
                $scores = array_filter(array_map(fn ($row) => $row['scores'][$q->id] ?? null, $rows), fn ($v) => $v !== null);
                $averages[$q->id] = $scores === [] ? null : array_sum($scores) / count($scores);
                $correct[$q->id] = count(array_filter($scores));
            }

            $tables[$type] = [
                'mc' => $questions->filter->isMultipleChoice()->values(),
                'likert' => $questions->filter->isLikert()->values(),
                'rows' => $rows,
                'averages' => $averages,
                'correct' => $correct,
            ];
        }

        return $tables;
    }

    /** Same cut-offs as the research workbook: >= 75 baik, >= 56 cukup. */
    public static function category(?int $percent): ?string
    {
        return match (true) {
            $percent === null => null,
            $percent >= 75 => 'BAIK',
            $percent >= 56 => 'CUKUP',
            default => 'KURANG',
        };
    }

    /** @return array<string, mixed> */
    private function row(?Result $result): array
    {
        $answers = $result?->answers->filter(fn (ResultAnswer $a) => $a->question !== null) ?? collect();
        [$likert, $mc] = $answers->partition(fn (ResultAnswer $a) => $a->question->isLikert());
        $weight = $mc->count() > 0 ? 100 / $mc->count() : 0;

        $scores = [];
        foreach ($mc as $a) {
            $scores[$a->question_id] = $a->is_correct ? $weight : 0;
        }
        foreach ($likert as $a) {
            $scores[$a->question_id] = (int) $a->points;
        }

        $percent = $result?->knowledgeScore();

        return [
            'scores' => $scores,
            'mc_total' => $mc->isEmpty() ? null : $mc->where('is_correct', true)->count() * $weight,
            'mc_percent' => $percent,
            'category' => self::category($percent),
            'likert_total' => $likert->isEmpty() ? null : (int) $likert->sum('points'),
            'likert_percent' => $result?->attitudeScore(),
        ];
    }
}
