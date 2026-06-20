<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Animal Quiz</title>
    @vite('resources/css/app.css')
    <!-- Fallback Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f08a00;
        }
        .option-btn {
            background-color: #fca103;
            color: white;
            font-weight: 800;
            font-size: 1.5rem;
            padding: 1.25rem;
            border-radius: 1rem;
            border: none;
            border-bottom: 5px solid #d68500;
            transition: all 0.1s;
            cursor: pointer;
            width: 100%;
        }
        .option-btn:hover {
            background-color: #ffad1f;
            transform: translateY(-2px);
            border-bottom-width: 7px;
        }
        .option-btn:active {
            transform: translateY(3px);
            border-bottom-width: 0;
            margin-bottom: 5px;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            text-decoration: none;
            transition: background 0.3s;
        }
        .back-btn:hover {
            background: rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 relative">

    <a href="{{ route('dashboard') }}" class="back-btn">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to Dashboard
    </a>

    <!-- White Container -->
    <div class="bg-white w-full max-w-xl min-h-[80vh] md:min-h-[90vh] flex flex-col items-center justify-center py-10 px-6 shadow-2xl relative rounded-xl" id="quiz-container">
        
        <div class="absolute top-6 right-6 font-bold text-gray-400" id="progress-text">1/5</div>

        <!-- Quiz Content -->
        <div id="quiz-content" class="w-full flex flex-col items-center">
            
            <!-- Animal Emoji -->
            <div id="animal-emoji" class="text-[8rem] leading-none mb-6">
                🐕
            </div>


            <!-- Question Text -->
            <h2 id="q-text" class="text-3xl font-extrabold text-[#1a202c] mb-8 text-center">
                What animal is this?
            </h2>

            <!-- Options Container -->
            <div id="options-container" class="w-full max-w-md flex flex-col gap-4">
                <!-- Options will be injected by JS -->
            </div>
            
        </div>

        <!-- Result Content -->
        <div id="result-content" class="w-full flex-col items-center hidden text-center">
            <div class="text-[6rem] mb-4">🏆</div>
            <h2 class="text-4xl font-extrabold text-[#1a202c] mb-4">Quiz Finished!</h2>
            <p class="text-2xl font-bold text-gray-600 mb-10" id="score-text">Your score: 5 / 5</p>
            
            <button onclick="restartQuiz()" class="bg-[#fca103] hover:bg-[#ffad1f] text-white font-extrabold text-2xl py-4 px-10 rounded-full shadow-lg transition-transform hover:scale-105">
                <i class="fa-solid fa-rotate-right mr-2"></i> Play Again
            </button>
        </div>

    </div>

    <script>
        const storageBase = "{{ asset('storage') }}";
        const quizData = [];

        const dbQuizzes = @json($quizzes);
        if (dbQuizzes && dbQuizzes.length > 0) {
            dbQuizzes.forEach(q => {
                quizData.push({
                    emoji: '🐾', 
                    image: q.image ? `${storageBase}/${q.image.replace(/^public\//, '')}` : null,
                    q_text: q.question, 
                    options: [q.option_1, q.option_2, q.option_3],
                    answer: q.correct_answer,
                    sound: q.hint || 'Meow!'
                });
            });
        } else {
            // No quizzes available - show empty state
            document.getElementById('quiz-content').innerHTML = `
                <div style="padding: 40px 20px; text-align: center;">
                    <div style="font-size: 80px; margin-bottom: 15px;">📭</div>
                    <div style="font-size: 24px; font-weight: 800; color: #1a202c; margin-bottom: 10px;">Belum Ada Quiz</div>
                    <div style="font-size: 16px; color: #6b7280;">Guru belum menambahkan quiz untuk kategori ini. Hubungi gurumu ya!</div>
                </div>
            `;
        }

        let currentQuestion = 0;
        let score = 0;

        const quizContent = document.getElementById('quiz-content');
        const resultContent = document.getElementById('result-content');
        const animalEmoji = document.getElementById('animal-emoji');
        const optionsContainer = document.getElementById('options-container');
        const progressText = document.getElementById('progress-text');
        const scoreText = document.getElementById('score-text');

        function loadQuestion() {
            const q = quizData[currentQuestion];
            
            if (q.image) {
                animalEmoji.innerHTML = `<img src="${q.image}" alt="Animal" style="max-width: 350px; max-height: 350px; border-radius: 1rem; margin: 0 auto; object-fit: cover;">`;
            } else {
                animalEmoji.textContent = q.emoji;
            }
            
            document.getElementById('q-text').textContent = q.q_text || 'What animal is this?';
            progressText.textContent = `${currentQuestion + 1}/${quizData.length}`;
            
            optionsContainer.innerHTML = '';
            q.options.forEach(opt => {
                const btn = document.createElement('button');
                btn.className = 'option-btn';
                btn.textContent = opt;
                btn.onclick = () => checkAnswer(opt, btn);
                optionsContainer.appendChild(btn);
            });
        }

        function checkAnswer(selected, clickedBtn) {
            const q = quizData[currentQuestion];
            const buttons = optionsContainer.querySelectorAll('.option-btn');
            
            // Disable all buttons to prevent multiple clicks
            buttons.forEach(b => b.disabled = true);

            if (selected === q.answer) {
                score++;
                clickedBtn.style.backgroundColor = '#22c55e';
                clickedBtn.style.borderBottomColor = '#16a34a';
            } else {
                clickedBtn.style.backgroundColor = '#ef4444';
                clickedBtn.style.borderBottomColor = '#dc2626';
                
                // Find correct button and make it green
                buttons.forEach(b => {
                    if (b.textContent === q.answer) {
                        b.style.backgroundColor = '#22c55e';
                        b.style.borderBottomColor = '#16a34a';
                    }
                });
            }
            
            // Wait 1 second before moving to next question
            setTimeout(() => {
                currentQuestion++;
                
                if (currentQuestion < quizData.length) {
                    loadQuestion();
                } else {
                    showResult();
                }
            }, 1000);
        }


        function showResult() {
            quizContent.classList.add('hidden');
            progressText.classList.add('hidden');
            
            resultContent.classList.remove('hidden');
            resultContent.classList.add('flex');
            
            scoreText.textContent = `Your score: ${score} / ${quizData.length}`;

            // Save progress
            fetch('{{ route("save.progress") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    category: 'Animal',
                    score: score,
                    total_questions: quizData.length
                })
            }).catch(console.error);
        }

        function restartQuiz() {
            currentQuestion = 0;
            score = 0;
            
            resultContent.classList.add('hidden');
            resultContent.classList.remove('flex');
            
            quizContent.classList.remove('hidden');
            progressText.classList.remove('hidden');
            
            loadQuestion();
        }

        // Initialize first question
        loadQuestion();
    </script>
</body>
</html>
