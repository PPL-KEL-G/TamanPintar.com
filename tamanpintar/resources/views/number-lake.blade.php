<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Number Lake Journey & Quiz</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #c7ebff;
            font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .cloud-decor {
            position: absolute;
            font-size: 80px;
            color: white;
            z-index: -1;
            opacity: 0.9;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }
        .main-card {
            background-color: #2ab1f5;
            border-radius: 28px;
            padding: 30px;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .water-decor {
            position: absolute;
            left: -20px;
            top: 60px;
            font-size: 150px;
            color: white;
            opacity: 0.05;
            z-index: 0;
        }
        .inner-container {
            background-color: #128fd3;
            border-radius: 20px;
            padding: 25px;
            margin-top: 25px;
            position: relative;
            z-index: 1;
        }
        .level-card {
            background-color: white;
            border-radius: 16px;
            padding: 35px 20px;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            text-decoration: none;
            display: block;
            cursor: pointer;
        }
        .level-card:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .emoji-icon {
            font-size: 50px;
            margin-bottom: 15px;
            line-height: 1;
        }
        .level-title {
            color: #0c33a6;
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 5px;
        }
        .level-desc {
            color: #1a4bc5;
            font-size: 15px;
            font-weight: 700;
        }
        .boy-peek {
            position: absolute;
            bottom: -22px;
            left: 30px;
            font-size: 45px;
            z-index: 10;
        }

        /* Quiz Specific Styles */
        .quiz-card {
            background-color: white;
            border-radius: 24px;
            padding: 50px 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            margin-top: 20px;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }
        .math-text {
            font-size: 40px;
            font-weight: 900;
            color: #0b45d4;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }
        .options-grid {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .option-btn {
            background-color: #06b6d4; /* cyan-500 */
            color: white;
            font-size: 32px;
            font-weight: 900;
            width: 80px;
            height: 80px;
            border-radius: 16px;
            border: none;
            cursor: pointer;
            box-shadow: 0 6px 0 #0891b2; /* cyan-600 */
            transition: transform 0.1s, box-shadow 0.1s, background-color 0.2s;
        }
        .option-btn:active {
            transform: translateY(6px);
            box-shadow: 0 0 0 #0891b2;
        }
        .option-btn:hover {
            background-color: #22d3ee;
        }
        .back-pill {
            background-color: white;
            color: #0c33a6;
            font-weight: bold;
            display: block;
            text-align: center;
            padding: 16px;
            border-radius: 50px;
            text-decoration: none;
            transition: background 0.3s;
            font-size: 18px;
            cursor: pointer;
            position: relative;
            z-index: 1;
            width: 100%;
            border: none;
        }
        .back-pill:hover {
            background-color: #f3f4f6;
        }

        /* Feedback Overlay Styles */
        .feedback-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            animation: fadeIn 0.2s ease-out;
        }
        .feedback-content {
            text-align: center;
            animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .feedback-icon {
            font-size: 80px;
            margin-bottom: 15px;
            line-height: 1;
        }
        .feedback-text {
            font-size: 36px;
            font-weight: 900;
        }
        .feedback-success {
            color: #10b981; /* green-500 */
        }
        .feedback-fail {
            color: #ef4444; /* red-500 */
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes popIn {
            from { transform: scale(0.7); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="relative overflow-x-hidden pt-10 pb-12">

    <!-- Decorative Clouds -->
    <i class="fa-solid fa-cloud cloud-decor" style="top: 15%; right: 10%; opacity: 0.7; font-size: 90px;"></i>
    <i class="fa-solid fa-cloud cloud-decor" style="bottom: 10%; left: 8%; opacity: 0.4; font-size: 110px;"></i>

    <!-- Top Navigation -->
    <div class="px-6 mb-8 max-w-5xl mx-auto">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-white text-blue-600 px-6 py-3 rounded-full font-bold shadow-md hover:bg-blue-50 transition">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Main Container -->
    <div class="px-6">
        <div class="main-card">
            <i class="fa-solid fa-water water-decor"></i>

            @php
                $level1Unlocked = true;
                
                $level1Prog = $progresses['Math 1'] ?? null;
                $level1Completed = $level1Prog && $level1Prog->total_questions > 0 && $level1Prog->score == $level1Prog->total_questions;
                $level2Unlocked = $level1Completed;

                $level2Prog = $progresses['Math 2'] ?? null;
                $level2Completed = $level2Prog && $level2Prog->total_questions > 0 && $level2Prog->score == $level2Prog->total_questions;
                $level3Unlocked = $level2Unlocked && $level2Completed;

                $level3Prog = $progresses['Math 3'] ?? null;
                $level3Completed = $level3Prog && $level3Prog->total_questions > 0 && $level3Prog->score == $level3Prog->total_questions;
                $level4Unlocked = $level3Unlocked && $level3Completed;

                $mathProgressRecord = $progresses['Math'] ?? null;
                $mathSkillsPercentage = 0;
                if ($mathProgressRecord && $mathProgressRecord->total_questions > 0) {
                    $mathSkillsPercentage = round(($mathProgressRecord->score / $mathProgressRecord->total_questions) * 100);
                }
            @endphp

            <!-- ================= MAP VIEW ================= -->
            <div id="map-view">
                <!-- Header -->
                <div class="flex items-center gap-3 text-white mb-2 relative z-10">
                    <i class="fa-solid fa-fish-fins text-3xl"></i>
                    <h1 class="text-3xl font-bold">Number Lake Journey</h1>
                </div>
                <p class="text-white text-opacity-90 font-semibold mb-2 relative z-10">Math Skills: {{ $mathSkillsPercentage }}%</p>

                <!-- Inner Grid -->
                <div class="inner-container">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        
                        <!-- Level 1 -->
                        @if($level1Unlocked)
                        <div onclick="startLevel(1)" class="level-card">
                            <div class="emoji-icon">🚶</div>
                            <h2 class="level-title">Level 1</h2>
                            <p class="level-desc">Counting</p>
                        </div>
                        @else
                        <div class="level-card opacity-60 cursor-not-allowed relative">
                            <i class="fa-solid fa-lock text-red-500 text-2xl absolute top-4 right-4"></i>
                            <div class="emoji-icon filter grayscale">🚶</div>
                            <h2 class="level-title text-gray-500">Level 1</h2>
                            <p class="level-desc text-gray-400">Locked</p>
                        </div>
                        @endif

                        <!-- Level 2 -->
                        @if($level2Unlocked)
                        <div onclick="startLevel(2)" class="level-card">
                            <div class="emoji-icon">🚣</div>
                            <h2 class="level-title">Level 2</h2>
                            <p class="level-desc">More Counting</p>
                        </div>
                        @else
                        <div class="level-card opacity-60 cursor-not-allowed relative">
                            <i class="fa-solid fa-lock text-red-500 text-2xl absolute top-4 right-4"></i>
                            <div class="emoji-icon filter grayscale">🚣</div>
                            <h2 class="level-title text-gray-500">Level 2</h2>
                            <p class="level-desc text-gray-400">Locked</p>
                        </div>
                        @endif

                        <!-- Level 3 -->
                        @if($level3Unlocked)
                        <div onclick="startLevel(3)" class="level-card">
                            <div class="boy-peek">👦</div>
                            <div class="emoji-icon">⛵</div>
                            <h2 class="level-title">Level 3</h2>
                            <p class="level-desc">Addition</p>
                        </div>
                        @else
                        <div class="level-card opacity-60 cursor-not-allowed relative">
                            <i class="fa-solid fa-lock text-red-500 text-2xl absolute top-4 right-4"></i>
                            <div class="emoji-icon filter grayscale">⛵</div>
                            <h2 class="level-title text-gray-500">Level 3</h2>
                            <p class="level-desc text-gray-400">Locked</p>
                        </div>
                        @endif

                        <!-- Level 4 -->
                        @if($level4Unlocked)
                        <div onclick="startLevel(4)" class="level-card">
                            <div class="emoji-icon">🛶</div>
                            <h2 class="level-title">Level 4</h2>
                            <p class="level-desc">Subtraction</p>
                        </div>
                        @else
                        <div class="level-card opacity-60 cursor-not-allowed relative">
                            <i class="fa-solid fa-lock text-red-500 text-2xl absolute top-4 right-4"></i>
                            <div class="emoji-icon filter grayscale">🛶</div>
                            <h2 class="level-title text-gray-500">Level 4</h2>
                            <p class="level-desc text-gray-400">Locked</p>
                        </div>
                        @endif

                    </div>
                </div>
            </div>


            <!-- ================= QUIZ VIEW ================= -->
            <div id="quiz-view" style="display: none;">
                
                <!-- Header -->
                <div class="flex items-center justify-between text-white mb-2 relative z-10">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-fish-fins text-3xl"></i>
                        <h1 class="text-3xl font-bold" id="quiz-level-title">Level 1</h1>
                    </div>
                    <div class="font-bold text-lg" id="quiz-progress">Question 1/2</div>
                </div>

                <!-- Quiz Questions -->
                <div id="quiz-area" class="quiz-card" style="position: relative;">
                    <!-- Feedback Overlay -->
                    <div id="feedback-overlay" class="feedback-overlay" style="display: none;">
                        <div class="feedback-content">
                            <div id="feedback-icon" class="feedback-icon">🎉</div>
                            <div id="feedback-text" class="feedback-text">Excellent!</div>
                        </div>
                    </div>

                    <div id="quiz-visual"></div>
                    <div id="quiz-text" class="math-text">🍎 + 🍎 = ?</div>
                    
                    <div id="quiz-options" class="options-grid">
                        <!-- Buttons injected via JS -->
                    </div>
                </div>

                <!-- Quiz Result -->
                <div id="result-area" class="quiz-card" style="display: none;">
                    <div class="text-8xl mb-4" id="result-emoji">🎉</div>
                    <div class="text-3xl font-bold text-blue-600 mb-2" id="result-title">Bagus Sekali!</div>
                    <div class="text-xl font-bold text-gray-700 mb-4" id="score-text">Skor kamu: 2 / 2</div>
                    <div class="text-lg font-bold mb-6" id="unlock-status-text" style="display: none;"></div>
                    
                    <div class="mt-8 flex justify-center gap-4">
                        <button onclick="backToMap()" class="bg-blue-500 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-600 transition">
                            <i class="fa-solid fa-map mr-2"></i> Kembali ke Peta
                        </button>
                    </div>
                </div>

                <!-- Bottom Button -->
                <button onclick="backToMap()" id="back-btn" class="back-pill">
                    Back to Map
                </button>

            </div>

        </div>
    </div>

    <!-- JavaScript Quiz Logic -->
    <script>
        const mapView = document.getElementById('map-view');
        const quizView = document.getElementById('quiz-view');
        
        const quizArea = document.getElementById('quiz-area');
        const resultArea = document.getElementById('result-area');
        const backBtn = document.getElementById('back-btn');
        
        const quizVisual = document.getElementById('quiz-visual');
        const quizText = document.getElementById('quiz-text');
        const quizOptions = document.getElementById('quiz-options');
        const quizProgress = document.getElementById('quiz-progress');
        const quizLevelTitle = document.getElementById('quiz-level-title');
        const scoreText = document.getElementById('score-text');

        // Quiz Data - only from DB
        const levelData = {
            1: [],
            2: [],
            3: [],
            4: []
        };

        const dbQuizzes = @json($quizzes);
        if (dbQuizzes && dbQuizzes.length > 0) {
            const filterMap = (level) => {
                const filtered = dbQuizzes.filter(q => q.category === `Math ${level}`);
                if (filtered.length > 0) {
                    return filtered.map(q => ({
                        visual: `<div class="text-5xl font-bold text-blue-500 mb-4">${q.question}</div>`,
                        text: q.hint || '= ?',
                        options: [q.option_1, q.option_2, q.option_3],
                        answer: q.correct_answer
                    }));
                }
                return [];
            };

            levelData[1] = filterMap(1);
            levelData[2] = filterMap(2);
            levelData[3] = filterMap(3);
            levelData[4] = filterMap(4);
        }

        let currentLevel = 1;
        let currentQuestionIndex = 0;
        let score = 0;
        let currentQuestions = [];

        // View Toggles
        function startLevel(level) {
            currentLevel = level;
            currentQuestions = levelData[level];
            currentQuestionIndex = 0;
            score = 0;
            
            quizLevelTitle.textContent = 'Level ' + level;
            
            mapView.style.display = 'none';
            quizView.style.display = 'block';
            
            quizArea.style.display = 'block';
            resultArea.style.display = 'none';
            backBtn.style.display = 'block';

            if (currentQuestions.length === 0) {
                quizArea.innerHTML = `
                    <div style="padding: 40px 20px; text-align: center;">
                        <div style="font-size: 60px; margin-bottom: 15px;">📭</div>
                        <div style="font-size: 22px; font-weight: bold; color: #0c33a6; margin-bottom: 10px;">Belum Ada Quiz</div>
                        <div style="font-size: 16px; color: #6b7280;">Guru belum menambahkan quiz untuk level ini. Hubungi gurumu ya!</div>
                    </div>
                `;
                quizProgress.textContent = '';
                return;
            }
            
            loadQuestion();
        }

        function backToMap() {
            // Reload the page to refresh level lock/unlock status and computed Math Skills percentage
            window.location.reload();
        }

        function loadQuestion() {
            const q = currentQuestions[currentQuestionIndex];
            quizVisual.innerHTML = q.visual;
            quizText.textContent = q.text;
            quizProgress.textContent = `Question ${currentQuestionIndex + 1}/${currentQuestions.length}`;
            
            quizOptions.innerHTML = '';
            q.options.forEach(opt => {
                const btn = document.createElement('button');
                btn.className = 'option-btn';
                btn.textContent = opt;
                btn.onclick = () => checkAnswer(opt);
                quizOptions.appendChild(btn);
            });
        }

        function checkAnswer(selected) {
            const q = currentQuestions[currentQuestionIndex];
            const feedbackOverlay = document.getElementById('feedback-overlay');
            const feedbackIcon = document.getElementById('feedback-icon');
            const feedbackText = document.getElementById('feedback-text');

            // Disable all option buttons
            const buttons = quizOptions.querySelectorAll('.option-btn');
            buttons.forEach(btn => btn.disabled = true);

            const isCorrect = (selected === q.answer);

            if (isCorrect) {
                score++;
                feedbackIcon.textContent = '🌟';
                feedbackText.textContent = 'Excellent!';
                feedbackText.className = 'feedback-text feedback-success';
            } else {
                feedbackIcon.textContent = '😢';
                feedbackText.textContent = 'Try Again!';
                feedbackText.className = 'feedback-text feedback-fail';
            }

            feedbackOverlay.style.display = 'flex';

            setTimeout(() => {
                feedbackOverlay.style.display = 'none';
                currentQuestionIndex++;

                if (currentQuestionIndex < currentQuestions.length) {
                    loadQuestion();
                } else {
                    showResult();
                }
            }, 1500);
        }

        function showResult() {
            quizArea.style.display = 'none';
            resultArea.style.display = 'block';
            backBtn.style.display = 'none';
            quizProgress.textContent = `Completed`;
            scoreText.textContent = `Skor kamu: ${score} / ${currentQuestions.length}`;

            const resultEmoji = document.getElementById('result-emoji');
            const resultTitle = document.getElementById('result-title');
            const unlockStatusText = document.getElementById('unlock-status-text');

            if (score === currentQuestions.length) {
                resultEmoji.textContent = '🏆';
                resultTitle.textContent = 'Sempurna!';
                resultTitle.className = 'text-3xl font-bold text-green-600 mb-2';
                if (currentLevel < 4) {
                    unlockStatusText.textContent = 'Selamat! Level berikutnya telah terbuka! 🔓';
                    unlockStatusText.className = 'text-lg font-bold text-green-600 mb-6';
                    unlockStatusText.style.display = 'block';
                } else {
                    unlockStatusText.textContent = 'Luar biasa! Kamu telah menyelesaikan semua level! 🌟';
                    unlockStatusText.className = 'text-lg font-bold text-purple-600 mb-6';
                    unlockStatusText.style.display = 'block';
                }
            } else {
                resultEmoji.textContent = '💪';
                resultTitle.textContent = 'Coba Lagi!';
                resultTitle.className = 'text-3xl font-bold text-blue-600 mb-2';
                unlockStatusText.textContent = 'Jawab semua pertanyaan dengan benar untuk membuka level berikutnya! 🔒';
                unlockStatusText.className = 'text-lg font-bold text-red-500 mb-6';
                unlockStatusText.style.display = 'block';
            }

            // Save progress
            fetch('{{ route("save.progress") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    category: 'Math ' + currentLevel,
                    score: score,
                    total_questions: currentQuestions.length
                })
            }).catch(console.error);
        }
    </script>
</body>
</html>