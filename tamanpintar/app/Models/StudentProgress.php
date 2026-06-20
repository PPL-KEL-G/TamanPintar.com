<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $table = 'student_progresses';

    protected $fillable = [
        'student_name',
        'category',
        'score',
        'total_questions'
    ];
}
