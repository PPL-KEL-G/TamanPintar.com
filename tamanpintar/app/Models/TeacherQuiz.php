<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherQuiz extends Model
{
    use HasFactory;

    protected $table = 'teacher_quizzes';

    protected $fillable = [
        'kelas',
        'category',
        'question',
        'image',
        'audio',
        'option_1',
        'option_2',
        'option_3',
        'correct_answer',
        'hint',
        'correct_message',
        'wrong_message',
        'progress_point',
    ];
}
