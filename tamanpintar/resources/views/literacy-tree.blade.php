<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Literacy Tree & Quiz</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        .page-shell {
            width: 100%;
            max-width: 980px;
            padding: 0 24px;
        }

        .main-card {
            background: linear-gradient(180deg, #22c55e 0%, #16a34a 100%);
            border-radius: 36px;
            box-shadow: 0 24px 60px rgba(22, 163, 74, 0.28);
            padding: clamp(28px, 5vw, 54px);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .main-card::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            background: rgba(255,255,255,0.08);
            border-radius: 999px;
            top: -120px;
            right: -120px;
        }

        .top-title {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
            position: relative;
            z-index: 1;
        }

        .top-title-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: rgba(255,255,255,0.18);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.25);
        }

        .top-title h1 {
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1;
            font-weight: 900;
            margin: 0;
            letter-spacing: -1.5px;
        }

        .progress-label {
            font-size: clamp(18px, 2.5vw, 26px);
            font-weight: 800;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .progress-wrapper {
            background: rgba(255,255,255,0.34);
            border-radius: 999px;
            height: 22px;
            overflow: hidden;
            margin-bottom: 34px;
            position: relative;
            z-index: 1;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #fde047, #fbbf24);
            border-radius: 999px;
            transition: width 0.35s ease;
        }

        .alphabet-panel {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.16);
            border-radius: 30px;
            padding: clamp(22px, 4vw, 34px);
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
        }

        .alphabet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .alphabet-header h2 {
            margin: 0;
            font-size: clamp(20px, 3vw, 28px);
            font-weight: 900;
        }

        .alphabet-header span {
            font-size: 14px;
            font-weight: 700;
            color: rgba(255,255,255,0.85);
            background: rgba(255,255,255,0.15);
            padding: 10px 14px;
            border-radius: 999px;
        }

        .letters-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 14px;
        }

        .letter-circle {
            aspect-ratio: 1 / 1;
            min-height: 62px;
            border-radius: 22px;
            border: none;
            background: linear-gradient(180deg, #fb923c 0%, #f97316 100%);
            color: white;
            font-weight: 900;
            font-size: clamp(20px, 2.6vw, 30px);
            cursor: pointer;
            box-shadow: 0 8px 0 #c2410c, 0 16px 24px rgba(0,0,0,0.12);
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.2s ease;
        }

        .letter-circle:hover {
            transform: translateY(-4px);
            background: linear-gradient(180deg, #fdba74 0%, #fb923c 100%);
        }

        .letter-circle:active {
            transform: translateY(6px);
            box-shadow: 0 2px 0 #c2410c, 0 8px 16px rgba(0,0,0,0.10);
        }

        .tree-helper {
            margin-top: 22px;
            text-align: center;
            color: rgba(255,255,255,0.92);
            font-weight: 700;
            font-size: 15px;
        }

        .start-btn {
            width: 100%;
            background: linear-gradient(180deg, #fde047 0%, #facc15 100%);
            color: #422006;
            font-weight: 900;
            font-size: 20px;
            padding: 18px 24px;
            border-radius: 999px;
            border: none;
            box-shadow: 0 8px 0 #ca8a04, 0 16px 26px rgba(0,0,0,0.14);
            cursor: pointer;
            transition: 0.15s ease;
            margin-top: 28px;
            position: relative;
            z-index: 1;
        }

        .start-btn:hover {
            transform: translateY(-3px);
        }

        .start-btn:active {
            transform: translateY(6px);
            box-shadow: 0 2px 0 #ca8a04, 0 8px 14px rgba(0,0,0,0.12);
        }

        .quiz-card {
            background-color: white;
            border-radius: 30px;
            padding: clamp(28px, 5vw, 48px);
            text-align: center;
            box-shadow: 0 18px 40px rgba(0,0,0,0.08);
            margin-top: 20px;
            margin-bottom: 25px;
            color: black;
        }

        .quiz-image {
            display: none;
            width: 190px;
            height: 190px;
            object-fit: contain;
            border-radius: 26px;
            background: #f8fafc;
            padding: 16px;
            margin: 0 auto 20px;
            box-shadow: 0 12px 28px rgba(15,23,42,0.08);
        }

        .listen-btn {
            display: none;
            margin: 0 auto 26px;
            background: linear-gradient(180deg, #60a5fa 0%, #3b82f6 100%);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 999px;
            font-size: 18px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 7px 0 #1d4ed8;
            transition: 0.15s;
        }

        .listen-btn:active {
            transform: translateY(6px);
            box-shadow: 0 1px 0 #1d4ed8;
        }

        .question-title {
            font-size: clamp(24px, 4vw, 38px);
            font-weight: 900;
            color: #065f46;
            margin-bottom: 34px;
            line-height: 1.2;
        }

        .options-grid {
            display: flex;
            justify-content: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .option-btn {
            background: linear-gradient(180deg, #fcd34d 0%, #f59e0b 100%);
            color: #78350f;
            font-size: 32px;
            font-weight: 900;
            width: 86px;
            height: 86px;
            border-radius: 20px;
            border: none;
            cursor: pointer;
            box-shadow: 0 7px 0 #d97706;
            transition: 0.15s ease;
        }

        .option-btn:hover {
            transform: translateY(-3px);
        }

        .option-btn:active {
            transform: translateY(6px);
            box-shadow: 0 1px 0 #d97706;
        }

        .feedback-box {
            display: none;
            margin-top: 28px;
            padding: 16px 20px;
            border-radius: 20px;
            font-size: 22px;
            font-weight: 900;
        }

        .feedback-correct {
            background: #d1fae5;
            color: #047857;
        }

        .feedback-wrong {
            background: #fee2e2;
            color: #dc2626;
        }

        .quiz-progress-text {
            color: white;
            font-weight: 900;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .back-pill {
            background-color: white;
            color: #059669;
            font-weight: 900;
            display: block;
            text-align: center;
            padding: 16px;
            border-radius: 999px;
            text-decoration: none;
            transition: 0.2s ease;
            font-size: 18px;
            cursor: pointer;
            border: none;
            width: 100%;
        }

        .back-pill:hover {
            background-color: #f3f4f6;
            transform: translateY(-2px);
        }

        .emoji-display {
            font-size: 92px;
            margin-bottom: 10px;
            line-height: 1;
        }

        .word-display {
            font-size: 34px;
            font-weight: 900;
            color: #16a34a;
            margin-bottom: 10px;
        }

        .question-text {
            color: #4b5563;
            font-size: 18px;
            margin-bottom: 18px;
        }

        @media (max-width: 800px) {
            .letters-grid {
                grid-template-columns: repeat(5, 1fr);
            }

            .alphabet-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 560px) {
            .page-shell {
                padding: 0 16px;
            }

            .main-card {
                border-radius: 28px;
                padding: 26px;
            }

            .letters-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
            }

            .letter-circle {
                min-height: 54px;
                border-radius: 18px;
            }

            .option-btn {
                width: 74px;
                height: 74px;
                font-size: 28px;
            }

            .quiz-image {
                width: 150px;
                height: 150px;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-r from-green-300 to-emerald-400 min-h-screen flex flex-col items-center justify-center py-12 relative overflow-x-hidden">

    <div class="page-shell">
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-white text-green-600 px-6 py-3 rounded-full font-bold shadow-md hover:bg-green-50 transition">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <div class="main-card">

            <div id="tree-view">
                <div class="top-title">
                    <div class="top-title-icon">📖</div>
                    <h1>Literacy Tree</h1>
                </div>

                <p class="progress-label">
                    Reading Progress:
                    <span id="tree-progress-text">{{ $progressPercent ?? 0 }}%</span>
                </p>

                <div class="progress-wrapper">
                    <div id="tree-progress-bar" class="progress-fill"></div>
                </div>

                <div class="alphabet-panel">
                    <div class="alphabet-header">
                        <h2>Alphabet Listening</h2>
                        <span>Click A–Z to listen</span>
                    </div>

                    @php
                        $letters = range('A', 'Z');
                    @endphp

                    <div class="letters-grid">
                        @foreach ($letters as $letter)
                            <button
                                type="button"
                                class="letter-circle"
                                onclick="speakLetter('{{ $letter }}')"
                                aria-label="{{ $letter }}">
                                {{ $letter }}
                            </button>
                        @endforeach
                    </div>

                    <p class="tree-helper">
                        Klik salah satu huruf untuk mendengarkan suaranya.
                    </p>
                </div>

                <button onclick="startQuiz()" class="start-btn">
                    🏆 Start Quiz
                </button>
            </div>

            <div id="quiz-view" style="display: none;">
                <div class="flex items-center gap-3 text-white mb-6">
                    <i class="fa-solid fa-trophy text-3xl text-yellow-300"></i>
                    <h1 class="text-2xl font-bold">Letter Quiz</h1>
                </div>

                <div class="quiz-progress-text">
                    Question <span id="current-question-text">1</span> of <span id="total-question-text">0</span>
                </div>

                <div class="progress-wrapper">
                    <div id="quiz-progress-bar" class="progress-fill"></div>
                </div>

                <div id="quiz-area" class="quiz-card">
                    <img id="quiz-image" class="quiz-image" src="" alt="Quiz Image">

                    <button id="listen-btn" type="button" class="listen-btn">
                        🔊 Listen
                    </button>

                    <div id="question-title" class="question-title">
                        Question
                    </div>

                    <div id="options" class="options-grid"></div>

                    <div id="feedback-box" class="feedback-box"></div>
                </div>

                <div id="result-area" class="quiz-card" style="display: none;">
                    <div class="emoji-display">🎉</div>
                    <div class="word-display">Hebat Sekali!</div>

                    <div class="question-text" id="score-text" style="font-size: 24px; font-weight: bold; color: #1f2937;">
                        Skor kamu: 0 / 0
                    </div>

                    <div class="question-text" id="point-text" style="font-size: 18px; font-weight: bold; color: #4b5563;">
                        Progress Point: 0
                    </div>

                    <div class="mt-6 flex justify-center gap-4">
                        <button onclick="restartQuiz()" class="bg-blue-500 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-600 transition rounded-full">
                            <i class="fa-solid fa-rotate-right mr-2"></i> Main Lagi
                        </button>
                    </div>
                </div>

                <button onclick="backToTree()" class="back-pill">
                    Back to Tree
                </button>
            </div>
        </div>
    </div>

    <script>
        const treeView = document.getElementById('tree-view');
        const quizView = document.getElementById('quiz-view');

        const quizArea = document.getElementById('quiz-area');
        const resultArea = document.getElementById('result-area');

        const questionTitleEl = document.getElementById('question-title');
        const optionsEl = document.getElementById('options');
        const scoreText = document.getElementById('score-text');
        const pointText = document.getElementById('point-text');

        const quizImage = document.getElementById('quiz-image');
        const listenBtn = document.getElementById('listen-btn');
        const feedbackBox = document.getElementById('feedback-box');

        const quizProgressBar = document.getElementById('quiz-progress-bar');
        const treeProgressBar = document.getElementById('tree-progress-bar');
        const treeProgressText = document.getElementById('tree-progress-text');
        const currentQuestionText = document.getElementById('current-question-text');
        const totalQuestionText = document.getElementById('total-question-text');

        const storageBaseUrl = "{{ asset('storage') }}";
        let savedProgressPercent = Number("{{ $progressPercent ?? 0 }}");

        const dbQuizzes = @json($quizzes);

        let questions = [];
        let currentQuestionIndex = 0;
        let score = 0;
        let earnedPoints = 0;
        let totalPoints = 0;

        const letterPronunciation = {
            A: 'ay',
            B: 'bee',
            C: 'see',
            D: 'dee',
            E: 'ee',
            F: 'eff',
            G: 'gee',
            H: 'aitch',
            I: 'eye',
            J: 'jay',
            K: 'kay',
            L: 'el',
            M: 'em',
            N: 'en',
            O: 'oh',
            P: 'pee',
            Q: 'cue',
            R: 'ar',
            S: 'ess',
            T: 'tee',
            U: 'you',
            V: 'vee',
            W: 'double you',
            X: 'ex',
            Y: 'why',
            Z: 'zee'
        };

        function makeStorageUrl(path) {
            if (!path) return null;

            if (path.startsWith('http://') || path.startsWith('https://')) {
                return path;
            }

            if (path.startsWith('/storage/')) {
                return path;
            }

            path = path
                .replace(/^public\//, '')
                .replace(/^storage\//, '')
                .replace(/^\/+/, '');

            return `${storageBaseUrl}/${path}`;
        }

        if (dbQuizzes && dbQuizzes.length > 0) {
            questions = dbQuizzes.map(q => ({
                questionText: q.question,
                options: [q.option_1, q.option_2, q.option_3],
                answer: q.correct_answer,

                image: makeStorageUrl(q.image),
                audio: makeStorageUrl(q.audio),

                hint: q.hint || '',
                correctMessage: q.correct_message || 'Hebat!',
                wrongMessage: q.wrong_message || `Salah! Jawaban yang benar adalah ${q.correct_answer}`,
                progressPoint: Number(q.progress_point || 10)
            }));

            totalPoints = questions.reduce((total, q) => total + q.progressPoint, 0);
            totalQuestionText.textContent = questions.length;
        } else {
            quizArea.innerHTML = `
                <div style="padding: 40px 20px; text-align: center;">
                    <div style="font-size: 60px; margin-bottom: 15px;">📭</div>
                    <div style="font-size: 22px; font-weight: bold; color: #065f46; margin-bottom: 10px;">Belum Ada Quiz</div>
                    <div style="font-size: 16px; color: #6b7280;">Guru belum menambahkan quiz untuk kategori ini.</div>
                </div>
            `;
            totalQuestionText.textContent = 0;
        }

        function speakText(text) {
            if (!window.speechSynthesis) return;

            const speech = new SpeechSynthesisUtterance(text);
            speech.lang = 'en-US';
            speech.rate = 0.82;
            speech.pitch = 1.05;

            speechSynthesis.cancel();
            speechSynthesis.speak(speech);
        }

        function speakLetter(letter) {
            speakText(letterPronunciation[letter] || letter);
        }

        function playAudioOrSpeak(q) {
            if (q.audio) {
                const audio = new Audio(q.audio);

                audio.play().catch(() => {
                    speakText(q.questionText);
                });
            } else {
                speakText(q.questionText);
            }
        }

        function setTreeProgress(percent) {
            percent = Math.max(0, Math.min(100, Number(percent || 0)));

            treeProgressText.textContent = percent + '%';
            treeProgressBar.style.width = percent + '%';
        }

        function updateQuizProgress() {
            if (!questions.length) {
                quizProgressBar.style.width = '0%';
                return;
            }

            const percent = Math.round((currentQuestionIndex / questions.length) * 100);

            quizProgressBar.style.width = percent + '%';
            currentQuestionText.textContent = Math.min(currentQuestionIndex + 1, questions.length);
        }

        function getCurrentProgressPercent() {
            if (!totalPoints) return 0;

            return Math.round((earnedPoints / totalPoints) * 100);
        }

        function startQuiz() {
            treeView.style.display = 'none';
            quizView.style.display = 'block';
            restartQuiz();
        }

        function backToTree() {
            quizView.style.display = 'none';
            treeView.style.display = 'block';
            setTreeProgress(savedProgressPercent);
        }

        function loadQuestion() {
            if (!questions.length) return;

            const q = questions[currentQuestionIndex];

            feedbackBox.style.display = 'none';
            feedbackBox.className = 'feedback-box';
            feedbackBox.innerHTML = '';

            questionTitleEl.textContent = q.questionText;

            if (q.image) {
                quizImage.src = q.image;
                quizImage.style.display = 'block';

                quizImage.onerror = function () {
                    console.error('Image failed to load:', q.image);
                    this.style.display = 'none';
                };
            } else {
                quizImage.src = '';
                quizImage.style.display = 'none';
            }

            if (q.audio) {
                listenBtn.style.display = 'inline-block';
                listenBtn.onclick = () => playAudioOrSpeak(q);
            } else {
                listenBtn.style.display = 'none';
            }

            optionsEl.innerHTML = '';

            q.options.forEach(opt => {
                const btn = document.createElement('button');

                btn.className = 'option-btn';
                btn.textContent = opt;
                btn.onclick = () => checkAnswer(opt);

                optionsEl.appendChild(btn);
            });

            updateQuizProgress();
        }

        function checkAnswer(selected) {
            const q = questions[currentQuestionIndex];

            optionsEl.querySelectorAll('button').forEach(btn => {
                btn.disabled = true;
                btn.style.opacity = '0.65';
                btn.style.cursor = 'not-allowed';

                if (btn.textContent === q.answer) {
                    btn.style.background = '#22c55e';
                    btn.style.color = 'white';
                    btn.style.boxShadow = '0 7px 0 #15803d';
                }
            });

            if (selected === q.answer) {
                score++;
                earnedPoints += q.progressPoint;

                feedbackBox.style.display = 'block';
                feedbackBox.classList.add('feedback-correct');
                feedbackBox.innerHTML = `✅ ${q.correctMessage}`;
            } else {
                feedbackBox.style.display = 'block';
                feedbackBox.classList.add('feedback-wrong');
                feedbackBox.innerHTML = `❌ ${q.wrongMessage}`;
            }

            setTimeout(() => {
                currentQuestionIndex++;

                if (currentQuestionIndex < questions.length) {
                    loadQuestion();
                } else {
                    showResult();
                }
            }, 1300);
        }

        function showResult() {
            quizArea.style.display = 'none';
            resultArea.style.display = 'block';

            quizProgressBar.style.width = '100%';

            const currentProgressPercent = getCurrentProgressPercent();
            const finalProgressPercent = currentProgressPercent;

            savedProgressPercent = finalProgressPercent;
            setTreeProgress(savedProgressPercent);

            scoreText.textContent = `Skor kamu: ${score} / ${questions.length}`;
            pointText.textContent = `Progress Point: ${earnedPoints} / ${totalPoints}`;

            fetch('{{ route("save.progress") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    category: 'Literacy',
                    score: earnedPoints,
                    total_questions: totalPoints
                })
            }).catch(console.error);
        }

        function restartQuiz() {
            currentQuestionIndex = 0;
            score = 0;
            earnedPoints = 0;

            quizArea.style.display = 'block';
            resultArea.style.display = 'none';

            setTreeProgress(savedProgressPercent);

            if (questions.length > 0) {
                loadQuestion();
            }
        }

        setTreeProgress(savedProgressPercent);
    </script>
</body>
</html>