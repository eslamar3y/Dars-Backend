<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionVideo extends Model
{
    protected $fillable = ['session_id', 'file_path', 'duration_seconds'];

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class);
    }
}
