<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'score',
        'mc_score',
        'likert_score',
        'type',
    ];

    /** Nilai pengetahuan (pilihan ganda), 0-100. Old rows without mc_score were all multiple choice. */
    public function knowledgeScore(): ?int
    {
        if ($this->mc_score !== null) {
            return (int) $this->mc_score;
        }

        return $this->likert_score === null ? (int) $this->score : null;
    }

    /** Nilai sikap (skala Likert), 0-100, or null when the test had no attitude items. */
    public function attitudeScore(): ?int
    {
        return $this->likert_score === null ? null : (int) $this->likert_score;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function answers()
    {
        return $this->hasMany(ResultAnswer::class);
    }
}
