<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\TeacherQuiz::insert([
    ['category' => 'Math 2', 'question' => '5 + 2 =', 'option_1' => '6', 'option_2' => '7', 'option_3' => '8', 'correct_answer' => '7', 'image' => null, 'hint' => null],
    ['category' => 'Math 2', 'question' => '8 + 1 =', 'option_1' => '7', 'option_2' => '9', 'option_3' => '10', 'correct_answer' => '9', 'image' => null, 'hint' => null],
    ['category' => 'Math 3', 'question' => '10 + 5 =', 'option_1' => '12', 'option_2' => '15', 'option_3' => '20', 'correct_answer' => '15', 'image' => null, 'hint' => null],
    ['category' => 'Math 3', 'question' => '12 + 6 =', 'option_1' => '18', 'option_2' => '16', 'option_3' => '22', 'correct_answer' => '18', 'image' => null, 'hint' => null],
    ['category' => 'Math 4', 'question' => '15 - 5 =', 'option_1' => '5', 'option_2' => '10', 'option_3' => '15', 'correct_answer' => '10', 'image' => null, 'hint' => null],
    ['category' => 'Math 4', 'question' => '9 - 4 =', 'option_1' => '3', 'option_2' => '5', 'option_3' => '6', 'correct_answer' => '5', 'image' => null, 'hint' => null]
]);
echo "Sample quizzes inserted successfully!\n";
