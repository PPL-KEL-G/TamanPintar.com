<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Student;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $progresses = [];
    
    $kelas = session('guru_kelas') ?? session('kelas_siswa');
    $totals = [
        'Literacy' => App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Literacy')->sum('progress_point') ?: 0,
        'Math' => App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'like', 'Math%')->count(),
        'Social' => App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Social')->count(),
        'Animal' => App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Animal')->count(),
    ];

    if (session('nama_siswa')) {
        $progresses = App\Models\StudentProgress::where('student_name', session('nama_siswa'))
            ->get()
            ->keyBy('category');
    }
    return view('dashboard', compact('progresses', 'totals'));
})->name('dashboard');


Route::post('/mulai-belajar', function (Request $request) {

    $request->validate([
        'nama' => 'required'
    ]);

    $student = Student::where('name', $request->nama)->first();
    
    if (!$student) {
        return back()->with('error', 'Nama kamu belum terdaftar! Silahkan hubungi guru.');
    }

    session([
        'nama_siswa' => $student->name,
        'kelas_siswa' => $student->kelas
    ]);

    return redirect('/dashboard');
});


// HALAMAN LOGIN GURU
Route::get('/teacher-login', function () {
    return view('teacher-login');
})->name('teacher.login');


Route::post('/teacher-login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
        session([
            'guru_login' => true,
            'guru_name' => \Illuminate\Support\Facades\Auth::user()->name,
            'guru_kelas' => \Illuminate\Support\Facades\Auth::user()->kelas
        ]);

        return redirect('/teacher-dashboard');
    }

    return back()->with('error', 'Email atau Password salah!');
});

Route::get('/teacher-register', function () {
    return view('teacher-register');
})->name('teacher.register');

Route::post('/teacher-register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'kode_kelas' => 'required|string',
    ]);

    // Map class codes (case-insensitive) to class names
    $kelasMap = [
        'tktmnpntraa' => 'TK - AA',
        'tktmnpntrab' => 'TK - AB',
        'tktmnpntrac' => 'TK - AC',
    ];

    $kodeInput = strtolower(trim($request->kode_kelas));

    if (!isset($kelasMap[$kodeInput])) {
        return back()->withErrors(['kode_kelas' => 'Kode kelas tidak valid. Silakan hubungi admin untuk mendapatkan kode kelas yang benar.'])->withInput();
    }

    $kelas = $kelasMap[$kodeInput];

    $user = App\Models\User::create([
        'name' => $request->name,
        'kelas' => $kelas,
        'email' => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    \Illuminate\Support\Facades\Auth::login($user);

    session([
        'guru_login' => true,
        'guru_name' => $user->name,
        'guru_kelas' => $user->kelas
    ]);

    return redirect('/teacher-dashboard');
});


Route::get('/teacher-dashboard', function () {

    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $students = Student::where('kelas', session('guru_kelas'))->get();

    $totals = [
        'Literacy' => App\Models\TeacherQuiz::where('kelas', session('guru_kelas'))->where('category', 'Literacy')->sum('progress_point') ?: 0,
        'Math' => App\Models\TeacherQuiz::where('kelas', session('guru_kelas'))->where('category', 'like', 'Math%')->count(),
        'Social' => App\Models\TeacherQuiz::where('kelas', session('guru_kelas'))->where('category', 'Social')->count(),
        'Animal' => App\Models\TeacherQuiz::where('kelas', session('guru_kelas'))->where('category', 'Animal')->count(),
    ];

    $allProgress = App\Models\StudentProgress::all();
    
    $studentProgresses = [];
    foreach($students as $student) {
        $studentProgresses[$student->name] = [
            'Literacy' => 0,
            'Math' => 0,
            'Social' => 0,
            'Animal' => 0
        ];
        
        $progs = $allProgress->filter(function ($p) use ($student) {
            return strcasecmp($p->student_name, $student->name) === 0;
        });
        
        foreach($progs as $p) {
            $cat = $p->category;
            if (isset($totals[$cat]) && $totals[$cat] > 0) {
                $studentProgresses[$student->name][$cat] = round(($p->score / $totals[$cat]) * 100);
            }
        }
    }

    $classAverages = [
        'Literacy' => 0,
        'Math' => 0,
        'Social' => 0,
        'Animal' => 0
    ];
    
    if (count($students) > 0) {
        foreach(['Literacy', 'Math', 'Social', 'Animal'] as $cat) {
            $sum = 0;
            foreach($students as $student) {
                $sum += $studentProgresses[$student->name][$cat];
            }
            $classAverages[$cat] = round($sum / count($students));
        }
    }

    return view('teacher-dashboard', compact('students', 'studentProgresses', 'classAverages'));
})->name('teacher.dashboard');

Route::post('/add-student', function (Request $request) {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $request->validate([
        'name' => 'required|unique:students,name',
        'age' => 'nullable|integer|max:10',
        'gender' => 'nullable|string'
    ], [
        'age.max' => 'Umur siswa maksimal adalah 10 tahun.'
    ]);

    Student::create([
        'name' => $request->name,
        'age' => $request->age,
        'gender' => $request->gender,
        'kelas' => session('guru_kelas')
    ]);

    return back()->with('success', 'Siswa berhasil ditambahkan!');
})->name('add.student');

Route::post('/delete-student/{id}', function ($id) {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $student = Student::findOrFail($id);
    
    // Delete their progress
    App\Models\StudentProgress::where('student_name', $student->name)->delete();
    
    $student->delete();

    return back()->with('success', 'Siswa berhasil dihapus!');
})->name('delete.student');

Route::get('/manage-quizzes', function () {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $allQuizzes = App\Models\TeacherQuiz::where('kelas', session('guru_kelas'))->get();

    // Group quizzes by category
    $literacy  = $allQuizzes->filter(fn($q) => $q->category === 'Literacy')->values();
    $social    = $allQuizzes->filter(fn($q) => $q->category === 'Social')->values();
    $animal    = $allQuizzes->filter(fn($q) => $q->category === 'Animal')->values();

    // Math quizzes sorted by level number (Math 1, Math 2, Math 3, Math 4)
    $math = $allQuizzes
        ->filter(fn($q) => str_starts_with($q->category, 'Math'))
        ->sortBy(fn($q) => (int) preg_replace('/\D/', '', $q->category))
        ->values();

    // Group math quizzes by sub-level
    $mathByLevel = $math->groupBy('category');

    $quizzes = $allQuizzes; // keep for modal JS

    return view('manage-quizzes', compact('quizzes', 'literacy', 'social', 'animal', 'math', 'mathByLevel'));
})->name('manage.quizzes');

Route::post('/add-quiz', function (Illuminate\Http\Request $request) {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $rules = [
        'category' => 'required|string',
        'question' => 'required|string',
        'image' => 'nullable|image|max:2048',
        'audio' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:5120',
        'option_1' => 'required|string',
        'option_2' => 'required|string',
        'option_3' => 'required|string',
        'correct_answer' => 'required|string',
        'hint' => 'nullable|string',
        'correct_message' => 'nullable|string',
        'wrong_message' => 'nullable|string',
        'progress_point' => 'nullable|integer'
    ];

    if ($request->category === 'Animal') {
        $rules['image'] = 'required|image|max:2048';
    }

    $request->validate($rules);

    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('quiz_images', 'public');
    }

    $audioPath = null;
    if ($request->hasFile('audio')) {
        $audioPath = $request->file('audio')->store('quiz_audios', 'public');
    }

    App\Models\TeacherQuiz::create([
        'kelas' => session('guru_kelas'),
        'category' => $request->category,
        'question' => $request->question,
        'image' => $imagePath,
        'audio' => $audioPath,
        'option_1' => $request->option_1,
        'option_2' => $request->option_2,
        'option_3' => $request->option_3,
        'correct_answer' => $request->correct_answer,
        'hint' => $request->hint,
        'correct_message' => $request->correct_message ?? 'Hebat!',
        'wrong_message' => $request->wrong_message ?? 'Yuk coba lagi!',
        'progress_point' => $request->progress_point ?? 10
    ]);

    return back()->with('success', 'Quiz berhasil ditambahkan!');
})->name('add.quiz');

Route::post('/edit-quiz/{id}', function (Illuminate\Http\Request $request, $id) {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    $request->validate([
        'category' => 'required|string',
        'question' => 'required|string',
        'image' => 'nullable|image|max:2048',
        'audio' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:5120',
        'option_1' => 'required|string',
        'option_2' => 'required|string',
        'option_3' => 'required|string',
        'correct_answer' => 'required|string',
        'hint' => 'nullable|string',
        'correct_message' => 'nullable|string',
        'wrong_message' => 'nullable|string',
        'progress_point' => 'nullable|integer'
    ]);

    $quiz = App\Models\TeacherQuiz::findOrFail($id);

    $imagePath = $quiz->image;
    if ($request->hasFile('image')) {
        if ($quiz->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($quiz->image);
        }
        $imagePath = $request->file('image')->store('quiz_images', 'public');
    }

    $audioPath = $quiz->audio;
    if ($request->hasFile('audio')) {
        if ($quiz->audio) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($quiz->audio);
        }
        $audioPath = $request->file('audio')->store('quiz_audios', 'public');
    }

    $quiz->update([
        'category' => $request->category,
        'question' => $request->question,
        'image' => $imagePath,
        'audio' => $audioPath,
        'option_1' => $request->option_1,
        'option_2' => $request->option_2,
        'option_3' => $request->option_3,
        'correct_answer' => $request->correct_answer,
        'hint' => $request->hint,
        'correct_message' => $request->correct_message ?? 'Hebat!',
        'wrong_message' => $request->wrong_message ?? 'Yuk coba lagi!',
        'progress_point' => $request->progress_point ?? 10
    ]);

    return back()->with('success', 'Quiz berhasil diperbarui!');
});

Route::post('/delete-quiz/{id}', function ($id) {
    if (!session('guru_login')) {
        return redirect('/teacher-login');
    }

    App\Models\TeacherQuiz::findOrFail($id)->delete();

    return back()->with('success', 'Quiz berhasil dihapus!');
});

Route::post('/teacher-logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    session()->forget(['guru_login', 'guru_name', 'guru_kelas']);
    return redirect('/');
})->name('teacher.logout');





Route::get('/literacy-tree', function () {
    $kelas = session('guru_kelas') ?? session('kelas_siswa');
    $quizzes = App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Literacy')->get();
    return view('literacy-tree', compact('quizzes'));
})->name('literacy-tree');

Route::get('/number-lake', function () {
    $kelas = session('guru_kelas') ?? session('kelas_siswa');
    $quizzes = App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'like', 'Math%')->get();
    
    $progresses = [];
    if (session('nama_siswa')) {
        $progresses = App\Models\StudentProgress::where('student_name', session('nama_siswa'))
            ->where('category', 'like', 'Math%')
            ->get()
            ->keyBy('category');
    }
    
    return view('number-lake', compact('quizzes', 'progresses'));
})->name('number-lake');

Route::get('/friendship-garden', function () {
    $kelas = session('guru_kelas') ?? session('kelas_siswa');
    $quizzes = App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Social')->get();
    return view('friendship-garden', compact('quizzes'));
})->name('friendship-garden');

Route::get('/animal-quiz', function () {
    $kelas = session('guru_kelas') ?? session('kelas_siswa');
    $quizzes = App\Models\TeacherQuiz::where('kelas', $kelas)->where('category', 'Animal')->get();
    return view('animal-quiz', compact('quizzes'));
})->name('animal-quiz');

Route::post('/save-progress', function (Illuminate\Http\Request $request) {
    if (!session('nama_siswa')) {
        return response()->json(['error' => 'Not logged in as student'], 401);
    }

    $request->validate([
        'category' => 'required|string',
        'score' => 'required|integer',
        'total_questions' => 'required|integer'
    ]);

    // Retrieve existing record to check if the new score is higher
    $existing = App\Models\StudentProgress::where('student_name', session('nama_siswa'))
        ->where('category', $request->category)
        ->first();

    if ($existing) {
        $existing->update([
            'score' => $request->score,
            'total_questions' => $request->total_questions
        ]);
    } else {
        App\Models\StudentProgress::create([
            'student_name' => session('nama_siswa'),
            'category' => $request->category,
            'score' => $request->score,
            'total_questions' => $request->total_questions
        ]);
    }

    // If the category is a specific Math level (e.g., Math 1, Math 2, etc.), recalculate the overall Math progress
    if (str_starts_with($request->category, 'Math ')) {
        $mathProgresses = App\Models\StudentProgress::where('student_name', session('nama_siswa'))
            ->where('category', 'like', 'Math %')
            ->get();
        
        $totalScore = 0;
        $totalQuestions = 0;
        
        foreach ($mathProgresses as $mp) {
            $totalScore += $mp->score;
            $totalQuestions += $mp->total_questions;
        }

        App\Models\StudentProgress::updateOrCreate(
            [
                'student_name' => session('nama_siswa'),
                'category' => 'Math'
            ],
            [
                'score' => $totalScore,
                'total_questions' => $totalQuestions
            ]
        );
    }

    return response()->json(['success' => true]);
})->name('save.progress');

Route::post('/logout-siswa', function () {
    session()->forget(['nama_siswa', 'kelas_siswa']);
    return redirect('/');
})->name('logout.siswa');

require __DIR__.'/auth.php';