<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionExam extends Model
{
    protected $fillable = ['session_id', 'questions', 'pass_score'];

    protected function casts(): array
    {
        return [
            'questions' => 'array',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }
}
