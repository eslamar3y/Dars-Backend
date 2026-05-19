<?php

namespace App\Models;

use App\Enums\SessionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Session',
    properties: [
        new OA\Property(property: 'id', type: 'integer'),
        new OA\Property(property: 'title', type: 'string'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'type', type: 'string', enum: ['video', 'assignment', 'exam']),
        new OA\Property(property: 'is_free_preview', type: 'boolean'),
        new OA\Property(property: 'order', type: 'integer'),
        new OA\Property(property: 'content', type: 'object', nullable: true, description: 'Session content (available if enrolled or free preview)'),
        new OA\Property(property: 'locked', type: 'boolean'),
    ]
)]
class Session extends Model
{
    use HasFactory;

    protected $table = 'course_sessions';

    protected $fillable = [
        'lesson_id', 'title', 'description',
        'type', 'is_free_preview', 'order',
    ];

    protected function casts(): array
    {
        return [
            'type' => SessionType::class,
            'is_free_preview' => 'boolean',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function video(): HasOne
    {
        return $this->hasOne(SessionVideo::class);
    }

    public function assignment(): HasOne
    {
        return $this->hasOne(SessionAssignment::class);
    }

    public function exam(): HasOne
    {
        return $this->hasOne(SessionExam::class);
    }

    public function content(): mixed
    {
        return match ($this->type) {
            SessionType::Video => $this->video,
            SessionType::Assignment => $this->assignment,
            SessionType::Exam => $this->exam,
        };
    }
}
