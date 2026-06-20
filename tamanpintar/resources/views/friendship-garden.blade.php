<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Friendship Garden & Quiz</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #c7ebff;
            font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .sun-decor {
            position: absolute;
            font-size: 80px;
            color: #fbbf24;
            top: 5%;
            right: 5%;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
            animation: spin 30s linear infinite;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        
        .main-card {
            background-color: #ff477e;
            border-radius: 28px;
            padding: 30px;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        }
        .inner-container {
            background-color: #e52b61;
            border-radius: 20px;
            padding: 40px 25px;
            margin-top: 25px;
            text-align: center;
            color: white;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.05);
        }
        .start-btn {
            background-color: white;
            color: #d81b60;
            font-weight: bold;
            display: block;
            text-align: center;
            padding: 18px;
            border-radius: 50px;
            text-decoration: none;
            transition: background 0.3s;
            font-size: 20px;
            cursor: pointer;
            width: 100%;
            border: none;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .start-btn:hover {
            background-color: #fce4ec;
        }
        .progress-bar-container {
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            height: 14px;
            width: 50%;
            margin: 0 auto;
            margin-top: 25px;
            overflow: hidden;
        }
        .progress-bar-fill {
            background-color: white;
            height: 100%;
            width: 50%;
            border-radius: 50px;
        }
        .top-back-btn {
            background-color: white;
            color: #d81b60;
            font-weight: bold;
        }
        .top-back-btn:hover {
            background-color: #fdf2f8;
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
        .emoji-display {
            font-size: 80px;
            margin-bottom: 15px;
            line-height: 1;
        }
        .context-text {
            color: #4b5563;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .question-text {
            color: #e11d48; /* bold red/pink */
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 30px;
        }
        .options-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 500px;
            margin: 0 auto;
        }
        .option-btn-a {
            background-color: #3b82f6; /* blue-500 */
            color: white;
            font-size: 18px;
            font-weight: 700;
            padding: 18px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            box-shadow: 0 5px 0 #2563eb; /* blue-600 */
            transition: transform 0.1s, box-shadow 0.1s;
            text-align: center;
        }
        .option-btn-a:active { transform: translateY(5px); box-shadow: 0 0 0 #2563eb; }
        
        .option-btn-b {
            background-color: #a855f7; /* purple-500 */
            color: white;
            font-size: 18px;
            font-weight: 700;
            padding: 18px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            box-shadow: 0 5px 0 #9333ea; /* purple-600 */
            transition: transform 0.1s, box-shadow 0.1s;
            text-align: center;
        }
        .option-btn-b:active { transform: translateY(5px); box-shadow: 0 0 0 #9333ea; }
        
        .back-pill-bottom {
            background-color: white;
            color: #d81b60;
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
        .back-pill-bottom:hover { background-color: #f3f4f6; }
        
        .progress-pill {
            background-color: white;
            color: #d81b60;
            font-weight: bold;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 16px;
        }
    </style>
</head>
<body class="relative overflow-x-hidden pt-10 pb-12">

    <!-- Decorative Sun -->
    <i class="fa-solid fa-sun sun-decor"></i>

    <!-- Top Navigation -->
    <div class="px-6 mb-8 max-w-5xl mx-auto">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full shadow-md transition top-back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Main Container -->
    <div class="px-6">
        <div class="main-card">
            
            <!-- ================= GARDEN VIEW ================= -->
            <div id="garden-view">
                <!-- Header -->
                <div class="flex items-center gap-3 text-white mb-2 relative z-10">
                    <i class="fa-solid fa-heart text-3xl"></i>
                    <h1 class="text-3xl font-bold">Friendship Garden</h1>
                </div>
                <p class="text-white text-opacity-90 font-semibold mb-2 relative z-10">Social Skills: 50%</p>

                <!-- Inner Grid -->
                <div class="inner-container">
                    
                    <div class="text-7xl mb-4">🏠</div>
                    
                    <h2 class="text-3xl font-bold mb-2">Social Manners House</h2>
                    <p class="text-lg opacity-90 mb-6">Learn how to be a good friend!</p>

                    <div class="flex justify-center gap-6 text-4xl mb-4">
                        <span>🌺</span>
                        <span>🌸</span>
                        <span>🌼</span>
                    </div>

                    <div class="progress-bar-container">
                        <div class="progress-bar-fill"></div>
                    </div>

                </div>
                
                <!-- Button -->
                <button onclick="startQuiz()" class="start-btn">
                    <i class="fa-regular fa-comment-dots mr-2"></i> Start Manners Quiz
                </button>
            </div>

            <!-- ================= QUIZ VIEW ================= -->
            <div id="quiz-view" style="display: none;">
                
                <!-- Header -->
                <div class="flex items-center justify-between text-white mb-2 relative z-10">
                    <div class="flex items-center gap-3">
                        <i class="fa-regular fa-comment-dots text-3xl"></i>
                        <h1 class="text-3xl font-bold">Manners Quiz</h1>
                    </div>
                    <div class="progress-pill" id="quiz-progress">1/5</div>
                </div>

                <!-- Quiz Questions -->
                <div id="quiz-area" class="quiz-card">
                    <div id="quiz-emoji" class="emoji-display">😢</div>
                    <div id="quiz-context" class="context-text">Your friend is crying</div>
                    <div id="quiz-question" class="question-text">What should you do?</div>
                    
                    <div id="options-container" class="options-grid">
                        <!-- injected via js -->
                    </div>
                </div>

                <!-- Quiz Result -->
                <div id="result-area" class="quiz-card" style="display: none;">
                    <div class="text-8xl mb-4">🌟</div>
                    <div class="text-3xl font-bold text-pink-600 mb-2">Kamu Teman yang Baik!</div>
                    <div class="text-xl font-bold text-gray-700" id="score-text">Skor kamu: 5 / 5</div>
                    
                    <div class="mt-8 flex justify-center gap-4">
                        <button onclick="backToGarden()" class="bg-pink-500 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-pink-600 transition">
                            <i class="fa-solid fa-seedling mr-2"></i> Kembali ke Taman
                        </button>
                    </div>
                </div>

                <!-- Bottom Button -->
                <button onclick="backToGarden()" id="back-btn" class="back-pill-bottom">
                    Back to Garden
                </button>

            </div>

        </div>
    </div>

    <!-- JavaScript Logic -->
    <script>
        const gardenView = document.getElementById('garden-view');
        const quizView = document.getElementById('quiz-view');
        
        const quizArea = document.getElementById('quiz-area');
        const resultArea = document.getElementById('result-area');
        const backBtn = document.getElementById('back-btn');
        
        const quizEmoji = document.getElementById('quiz-emoji');
        const quizContext = document.getElementById('quiz-context');
        const quizQuestion = document.getElementById('quiz-question');
        const btnOptA = document.getElementById('btn-opt-a');
        const btnOptB = document.getElementById('btn-opt-b');
        const quizProgress = document.getElementById('quiz-progress');
        const scoreText = document.getElementById('score-text');

        // Quiz Questions Data
        const dbQuizzes = @json($quizzes);
        let questions = [];

        if (dbQuizzes && dbQuizzes.length > 0) {
            questions = dbQuizzes.map(q => ({
                emoji: '🤝', 
                context: q.question, 
                question: q.hint || 'What should you do?', 
                options: [q.option_1, q.option_2, q.option_3].filter(o => o && o.trim() !== ''),
                answer: q.correct_answer
            }));
        } else {
            // No quizzes available from DB
            document.getElementById('quiz-area').innerHTML = `
                <div style="padding: 40px 20px; text-align: center;">
                    <div style="font-size: 60px; margin-bottom: 15px;">📭</div>
                    <div style="font-size: 22px; font-weight: bold; color: #d81b60; margin-bottom: 10px;">Belum Ada Quiz</div>
                    <div style="font-size: 16px; color: #6b7280;">Guru belum menambahkan quiz untuk kategori ini. Hubungi gurumu ya!</div>
                </div>
            `;
        }

        let currentQuestionIndex = 0;
        let score = 0;

        function startQuiz() {
            currentQuestionIndex = 0;
            score = 0;
            
            gardenView.style.display = 'none';
            quizView.style.display = 'block';
            
            quizArea.style.display = 'block';
            resultArea.style.display = 'none';
            backBtn.style.display = 'block';
            
            loadQuestion();
        }

        function backToGarden() {
            quizView.style.display = 'none';
            gardenView.style.display = 'block';
        }

        function loadQuestion() {
            const q = questions[currentQuestionIndex];
            quizEmoji.textContent = q.emoji;
            quizContext.textContent = q.context;
            quizQuestion.textContent = q.question;
            
            const optionsContainer = document.getElementById('options-container');
            optionsContainer.innerHTML = '';
            
            q.options.forEach((opt, index) => {
                const btn = document.createElement('button');
                btn.className = index % 2 === 0 ? 'option-btn-a' : 'option-btn-b';
                btn.textContent = opt;
                btn.onclick = () => checkAnswer(opt);
                optionsContainer.appendChild(btn);
            });
            
            quizProgress.textContent = `${currentQuestionIndex + 1}/${questions.length}`;
        }

        function checkAnswer(selected) {
            const q = questions[currentQuestionIndex];
            
            if (selected === q.answer) {
                score++;
            } 

            currentQuestionIndex++;
            
            if (currentQuestionIndex < questions.length) {
                loadQuestion();
            } else {
                showResult();
            }
        }

        function showResult() {
            quizArea.style.display = 'none';
            resultArea.style.display = 'block';
            backBtn.style.display = 'none';
            quizProgress.textContent = `Completed`;
            scoreText.textContent = `Skor kamu: ${score} / ${questions.length}`;

            // Save progress
            fetch('{{ route("save.progress") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    category: 'Social',
                    score: score,
                    total_questions: questions.length
                })
            }).catch(console.error);
        }
    </script>
</body>
</html>