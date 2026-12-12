<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WrittingQuestion extends Model
{
    use HasFactory;

    protected $guarded = [];

    // WrittingQuestion.php
    protected $casts = [
        'batch_id' => 'array',
    ];
}
