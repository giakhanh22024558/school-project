<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'difficulty',
    ];

    protected $casts = [
        'difficulty' => 'integer',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }
}
