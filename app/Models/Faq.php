<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'question',
        'answer',
        'question_ar',
        'answer_ar',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Multilingual Accessors
     */
    public function getQuestionAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->question_ar ? $this->question_ar : $value;
    }

    public function getAnswerAttribute($value)
    {
        return app()->getLocale() === 'ar' && $this->answer_ar ? $this->answer_ar : $value;
    }
}
