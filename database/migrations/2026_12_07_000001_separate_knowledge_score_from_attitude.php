<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * results.score used to average multiple-choice (pengetahuan) and Likert (sikap) points
 * together. It now holds the knowledge score only; the attitude score stays in likert_score.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('results')
            ->whereNotNull('mc_score')
            ->update(['score' => DB::raw('mc_score')]);
    }

    public function down(): void
    {
        // The old combined score is not restored: it can be recomputed from result_answers if ever needed.
    }
};
