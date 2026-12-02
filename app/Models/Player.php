<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Player extends Model
{
    #[Scope]
    protected function withBirthDate(Builder $query): void
    {
        $query->addSelect(['birth_date' => Answer::query()->select('answers.value')
            ->join('questions', 'questions.id', '=', 'answers.question_id')
            ->whereColumn('answers.player_id', 'players.id')
            ->where('questions.code', Question::BIRTH_DATE_CODE)
            ->limit(1)]);
    }

    public static function ageFrom(?string $value): ?int
    {
        if ($value === null || ! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts)
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
            || $value > today()->toDateString()) {
            return null;
        }

        return (int) Carbon::parse($value)->diffInYears(today());
    }

    protected $fillable = ['nickname', 'server', 'notes', 'interviewed_on'];

    protected function casts(): array
    {
        return ['interviewed_on' => 'date', 'revision' => 'integer'];
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }
}
