<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionAssignment extends Model
{
    protected $fillable = ['session_id', 'instructions', 'due_days'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }
}
