<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercise_id',
        'type',
        'question_text',
        'score',
        'order_index',
        'metadata',
    ];

    protected $casts = [
        'score' => 'float',
        'order_index' => 'integer',
        'metadata' => 'array',
    ];

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function choices()
    {
        return $this->hasMany(QuestionChoice::class)->orderBy('order_index');
    }

    public function answers()
    {
        return $this->hasMany(QuestionAnswer::class);
    }
}
