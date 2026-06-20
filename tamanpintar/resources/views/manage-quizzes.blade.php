<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quizzes</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f3e8ff;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* ===== HEADER ===== */
        .header {
            background: white;
            border-radius: 20px;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            gap: 20px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .user-avatar {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, #9333ea, #7c3aed);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }

        .header-titles h1 {
            color: #1e293b;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 2px;
        }

        .header-titles p {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
        }

        .header-right {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 11px 22px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        /* ===== TABS ===== */
        .tabs {
            display: flex;
            gap: 16px;
            margin-bottom: 30px;
        }

        .tab {
            flex: 1;
            padding: 16px;
            text-align: center;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .tab-active {
            background: linear-gradient(135deg, #9333ea, #7c3aed);
            color: white;
            box-shadow: 0 4px 20px rgba(147, 51, 234, 0.4);
        }

        .tab-inactive {
            background: white;
            color: #475569;
        }

        .tab-inactive:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        /* ===== ALERTS ===== */
        .alert {
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border-left: 5px solid #10b981;
        }

        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border-left: 5px solid #ef4444;
        }

        /* ===== ADD BUTTON ROW ===== */
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .action-bar h2 {
            color: #1e293b;
            font-size: 22px;
            font-weight: 800;
        }

        .btn-add {
            background: linear-gradient(135deg, #9333ea, #7c3aed);
            color: white;
            padding: 13px 28px;
            border-radius: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 20px rgba(147, 51, 234, 0.35);
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 28px rgba(147, 51, 234, 0.5);
        }

        /* ===== CATEGORY PANELS ===== */
        .category-panel {
            border-radius: 20px;
            margin-bottom: 24px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .category-panel:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .panel-header {
            padding: 18px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            user-select: none;
            transition: opacity 0.2s;
        }

        .panel-header:hover {
            opacity: 0.92;
        }

        .panel-header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .panel-icon {
            font-size: 26px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .panel-title {
            font-size: 20px;
            font-weight: 800;
            color: white;
            text-shadow: 0 1px 3px rgba(0,0,0,0.15);
        }

        .panel-badge {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(4px);
            color: white;
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
        }

        /* Gradient headers */
        .panel-literacy .panel-header {
            background: linear-gradient(135deg, #10b981, #059669, #047857);
        }

        .panel-math .panel-header {
            background: linear-gradient(135deg, #06b6d4, #0891b2, #0e7490);
        }

        .panel-social .panel-header {
            background: linear-gradient(135deg, #f472b6, #ec4899, #db2777);
        }

        .panel-animal .panel-header {
            background: linear-gradient(135deg, #fb923c, #f97316, #ea580c);
        }

        .panel-body {
            background: white;
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
        }

        .panel-body.open {
            padding: 24px 28px;
            max-height: 2000px;
        }

        .panel-empty {
            text-align: center;
            color: #94a3b8;
            font-size: 15px;
            font-weight: 600;
            padding: 30px 0;
        }

        .panel-chevron {
            color: white;
            font-size: 18px;
            transition: transform 0.3s ease;
            margin-left: 12px;
        }

        .panel-chevron.rotated {
            transform: rotate(180deg);
        }

        /* ===== LEVEL SECTION (Math) ===== */
        .level-section {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 16px;
            background: #f8fafc;
            transition: border-color 0.2s;
        }

        .level-section:hover {
            border-color: #06b6d4;
        }

        .level-section:last-child {
            margin-bottom: 0;
        }

        .level-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .level-icon {
            font-size: 20px;
        }

        .level-title {
            font-size: 16px;
            font-weight: 800;
            color: #0891b2;
        }

        /* ===== QUIZ ITEM ROW ===== */
        .quiz-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            background: #f1f5f9;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
            gap: 16px;
        }

        .quiz-item:last-child {
            margin-bottom: 0;
        }

        .quiz-item:hover {
            background: #e2e8f0;
            transform: translateX(4px);
        }

        .quiz-item-left {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            min-width: 0;
        }

        .quiz-number {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        .quiz-number-lit { background: #d1fae5; color: #047857; }
        .quiz-number-math { background: #cffafe; color: #0e7490; }
        .quiz-number-social { background: #fce7f3; color: #be185d; }
        .quiz-number-animal { background: #ffedd5; color: #c2410c; }

        .quiz-question-text {
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .quiz-item-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .quiz-pill {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
        }

        .pill-answer { background: #d1fae5; color: #047857; }
        .pill-audio { background: #dbeafe; color: #1d4ed8; }
        .pill-image { background: #ffedd5; color: #c2410c; }
        .pill-points { background: #f3e8ff; color: #7e22ce; }

        .btn-edit-sm, .btn-delete-sm {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .btn-edit-sm {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-edit-sm:hover {
            background: #bfdbfe;
            transform: scale(1.1);
        }

        .btn-delete-sm {
            background: #fee2e2;
            color: #ef4444;
        }

        .btn-delete-sm:hover {
            background: #fecaca;
            transform: scale(1.1);
        }

        /* Options preview bubbles */
        .options-preview {
            display: flex;
            gap: 6px;
            margin-top: 6px;
        }

        .option-bubble {
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            background: #e2e8f0;
            color: #64748b;
            transition: all 0.2s;
        }

        .option-bubble.correct {
            background: #d1fae5;
            color: #047857;
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            width: 880px;
            max-width: 95%;
            padding: 32px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
            border: 1px solid #e2e8f0;
        }

        .modal-content h2 {
            color: #1e293b;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .category-group {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .category-btn {
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
            font-size: 14px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .category-btn:hover {
            border-color: #9333ea;
            color: #7e22ce;
        }

        .category-btn.active {
            border-color: #9333ea;
            background: #f3e8ff;
            color: #7e22ce;
        }

        .sub-category-container {
            display: none;
            margin-bottom: 20px;
        }

        .sub-category-container.active {
            display: block;
        }

        .sub-category-title {
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sub-category-group {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .sub-category-btn {
            padding: 16px;
            border-radius: 14px;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .sub-category-btn:hover {
            border-color: #0891b2;
        }

        .sub-category-btn.active {
            border-color: #0891b2;
            background: #ecfeff;
        }

        .sub-category-btn .icon {
            font-size: 22px;
            margin-bottom: 4px;
            color: #64748b;
        }

        .sub-category-btn.active .icon {
            color: #0891b2;
        }

        .sub-category-btn .level {
            font-size: 13px;
            font-weight: 800;
            color: #64748b;
        }

        .sub-category-btn.active .level {
            color: #0891b2;
        }

        .sub-category-btn .desc {
            font-size: 11px;
            color: #94a3b8;
            font-weight: 600;
            text-align: center;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .form-helper {
            display: block;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 6px;
            line-height: 1.5;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            background: #f8fafc;
            color: #1e293b;
            font-family: inherit;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: #9333ea;
            box-shadow: 0 0 0 3px rgba(147,51,234,0.1);
        }

        textarea.form-control {
            height: 100px;
            resize: none;
        }

        .current-media {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
            display: none;
        }

        .current-media.active {
            display: block;
        }

        .modal-actions {
            display: flex;
            gap: 14px;
            margin-top: 28px;
        }

        .btn-save {
            flex: 1;
            padding: 15px;
            border-radius: 14px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            font-weight: 800;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
            box-shadow: 0 4px 16px rgba(16,185,129,0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(16,185,129,0.45);
        }

        .btn-cancel {
            flex: 1;
            padding: 15px;
            border-radius: 14px;
            background: #e2e8f0;
            color: #475569;
            font-weight: 800;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
        }

        .btn-cancel:hover {
            background: #cbd5e1;
            color: #1e293b;
        }

        /* ===== SCROLLBAR ===== */
        .modal-content::-webkit-scrollbar {
            width: 6px;
        }
        .modal-content::-webkit-scrollbar-track {
            background: transparent;
        }
        .modal-content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 900px) {
            body { padding: 16px; }
            .header { flex-direction: column; align-items: flex-start; }
            .category-group,
            .sub-category-group,
            .form-row { grid-template-columns: 1fr 1fr; }
            .quiz-item { flex-direction: column; align-items: flex-start; }
            .quiz-item-right { width: 100%; justify-content: flex-end; margin-top: 8px; }
        }

        @media (max-width: 600px) {
            .tabs { flex-direction: column; }
            .action-bar { flex-direction: column; gap: 14px; align-items: stretch; }
            .category-group,
            .sub-category-group,
            .form-row { grid-template-columns: 1fr; }
            .modal-actions { flex-direction: column; }
            .header-right { width: 100%; }
            .btn { justify-content: center; }
            .quiz-pill { display: none; }
        }

        /* Animate panel entrance */
        .category-panel {
            animation: panelSlideIn 0.5s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }

        @keyframes panelSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .category-panel:nth-child(1) { animation-delay: 0.05s; }
        .category-panel:nth-child(2) { animation-delay: 0.1s; }
        .category-panel:nth-child(3) { animation-delay: 0.15s; }
        .category-panel:nth-child(4) { animation-delay: 0.2s; }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <div class="user-avatar">
                <i class="fa-regular fa-user"></i>
            </div>
            <div class="header-titles">
                <h1>Teacher Dashboard</h1>
                <p>
                    <i class="fa-solid fa-chalkboard-user"></i> {{ session('guru_name') ?? 'Guru' }}
                    &nbsp;|&nbsp; 
                    <i class="fa-solid fa-school"></i> {{ session('guru_kelas') ?? 'Kelas' }}
                </p>
            </div>
        </div>

        <div class="header-right">
            <a href="/" class="btn btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>

            <form action="{{ route('teacher.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- TABS -->
    <div class="tabs">
        <a href="{{ route('teacher.dashboard') }}" class="tab tab-inactive">
            <i class="fa-solid fa-chart-simple"></i> Student Progress
        </a>

        <a href="{{ route('manage.quizzes') }}" class="tab tab-active">
            <i class="fa-regular fa-pen-to-square"></i> Manage Quizzes
        </a>
    </div>

    <!-- ALERTS -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- ACTION BAR -->
    <div class="action-bar">
        <h2>📚 Manage Quizzes</h2>

        <button class="btn-add" onclick="openModal()">
            <i class="fa-solid fa-plus"></i> Add New Question
        </button>
    </div>

    <!-- ===== CATEGORY PANELS ===== -->

    <!-- 1. LITERACY TREE -->
    <div class="category-panel panel-literacy">
        <div class="panel-header" onclick="togglePanel('literacy')">
            <div class="panel-header-left">
                <span class="panel-icon">🌳</span>
                <span class="panel-title">Literacy Tree</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="panel-badge">{{ $literacy->count() }} soal</span>
                <i class="fa-solid fa-chevron-down panel-chevron" id="chevron-literacy"></i>
            </div>
        </div>
        <div class="panel-body" id="panel-literacy">
            @if($literacy->count() === 0)
                <div class="panel-empty">
                    <i class="fa-solid fa-book-open" style="font-size:28px; margin-bottom:10px; display:block; opacity:0.4;"></i>
                    Belum ada soal untuk kategori ini.
                </div>
            @else
                @foreach($literacy as $index => $quiz)
                    <div class="quiz-item">
                        <div class="quiz-item-left">
                            <div class="quiz-number quiz-number-lit">{{ $index + 1 }}</div>
                            <div>
                                <div class="quiz-question-text">{{ \Illuminate\Support\Str::limit($quiz->question, 80) }}</div>
                                <div class="options-preview">
                                    <span class="option-bubble {{ $quiz->option_1 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_1 }}</span>
                                    <span class="option-bubble {{ $quiz->option_2 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_2 }}</span>
                                    <span class="option-bubble {{ $quiz->option_3 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_3 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="quiz-item-right">
                            @if(!empty($quiz->audio))
                                <span class="quiz-pill pill-audio"><i class="fa-solid fa-volume-high"></i> Audio</span>
                            @endif
                            <span class="quiz-pill pill-points">{{ $quiz->progress_point ?? 10 }} pts</span>
                            <button type="button" class="btn-edit-sm" onclick="openEditModal({{ $quiz->id }})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ url('/delete-quiz/' . $quiz->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus soal ini?');" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-delete-sm" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- 2. NUMBER LAKE JOURNEY -->
    <div class="category-panel panel-math">
        <div class="panel-header" onclick="togglePanel('math')">
            <div class="panel-header-left">
                <span class="panel-icon">🚣</span>
                <span class="panel-title">Number Lake Journey</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="panel-badge">{{ $math->count() }} soal</span>
                <i class="fa-solid fa-chevron-down panel-chevron" id="chevron-math"></i>
            </div>
        </div>
        <div class="panel-body" id="panel-math">
            @if($math->count() === 0)
                <div class="panel-empty">
                    <i class="fa-solid fa-calculator" style="font-size:28px; margin-bottom:10px; display:block; opacity:0.4;"></i>
                    Belum ada soal untuk kategori ini.
                </div>
            @else
                @php
                    $levelMeta = [
                        'Math 1' => ['icon' => '🔥', 'name' => 'Level 1 — Counting'],
                        'Math 2' => ['icon' => '⛵', 'name' => 'Level 2 — More Counting'],
                        'Math 3' => ['icon' => '🚤', 'name' => 'Level 3 — Addition'],
                        'Math 4' => ['icon' => '🚢', 'name' => 'Level 4 — Subtraction'],
                    ];
                @endphp

                @foreach(['Math 1', 'Math 2', 'Math 3', 'Math 4'] as $lvl)
                    @if(isset($mathByLevel[$lvl]) && $mathByLevel[$lvl]->count() > 0)
                        <div class="level-section">
                            <div class="level-header">
                                <span class="level-icon">{{ $levelMeta[$lvl]['icon'] ?? '📐' }}</span>
                                <span class="level-title">{{ $levelMeta[$lvl]['name'] ?? $lvl }}</span>
                            </div>

                            @foreach($mathByLevel[$lvl] as $index => $quiz)
                                <div class="quiz-item">
                                    <div class="quiz-item-left">
                                        <div class="quiz-number quiz-number-math">{{ $index + 1 }}</div>
                                        <div>
                                            <div class="quiz-question-text">{{ \Illuminate\Support\Str::limit($quiz->question, 80) }}</div>
                                            <div class="options-preview">
                                                <span class="option-bubble {{ $quiz->option_1 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_1 }}</span>
                                                <span class="option-bubble {{ $quiz->option_2 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_2 }}</span>
                                                <span class="option-bubble {{ $quiz->option_3 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_3 }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="quiz-item-right">
                                        <span class="quiz-pill pill-points">{{ $quiz->progress_point ?? 10 }} pts</span>
                                        <button type="button" class="btn-edit-sm" onclick="openEditModal({{ $quiz->id }})" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <form action="{{ url('/delete-quiz/' . $quiz->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus soal ini?');" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-delete-sm" title="Delete">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </div>

    <!-- 3. FRIENDSHIP GARDEN -->
    <div class="category-panel panel-social">
        <div class="panel-header" onclick="togglePanel('social')">
            <div class="panel-header-left">
                <span class="panel-icon">🌸</span>
                <span class="panel-title">Friendship Garden</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="panel-badge">{{ $social->count() }} soal</span>
                <i class="fa-solid fa-chevron-down panel-chevron" id="chevron-social"></i>
            </div>
        </div>
        <div class="panel-body" id="panel-social">
            @if($social->count() === 0)
                <div class="panel-empty">
                    <i class="fa-solid fa-heart" style="font-size:28px; margin-bottom:10px; display:block; opacity:0.4;"></i>
                    Belum ada soal untuk kategori ini.
                </div>
            @else
                @foreach($social as $index => $quiz)
                    <div class="quiz-item">
                        <div class="quiz-item-left">
                            <div class="quiz-number quiz-number-social">{{ $index + 1 }}</div>
                            <div>
                                <div class="quiz-question-text">{{ \Illuminate\Support\Str::limit($quiz->question, 80) }}</div>
                                <div class="options-preview">
                                    <span class="option-bubble {{ $quiz->option_1 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_1 }}</span>
                                    <span class="option-bubble {{ $quiz->option_2 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_2 }}</span>
                                    <span class="option-bubble {{ $quiz->option_3 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_3 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="quiz-item-right">
                            <span class="quiz-pill pill-points">{{ $quiz->progress_point ?? 10 }} pts</span>
                            <button type="button" class="btn-edit-sm" onclick="openEditModal({{ $quiz->id }})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ url('/delete-quiz/' . $quiz->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus soal ini?');" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-delete-sm" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- 4. ANIMAL QUIZ -->
    <div class="category-panel panel-animal">
        <div class="panel-header" onclick="togglePanel('animal')">
            <div class="panel-header-left">
                <span class="panel-icon">🐾</span>
                <span class="panel-title">Animal Quiz</span>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="panel-badge">{{ $animal->count() }} soal</span>
                <i class="fa-solid fa-chevron-down panel-chevron" id="chevron-animal"></i>
            </div>
        </div>
        <div class="panel-body" id="panel-animal">
            @if($animal->count() === 0)
                <div class="panel-empty">
                    <i class="fa-solid fa-paw" style="font-size:28px; margin-bottom:10px; display:block; opacity:0.4;"></i>
                    Belum ada soal untuk kategori ini.
                </div>
            @else
                @foreach($animal as $index => $quiz)
                    <div class="quiz-item">
                        <div class="quiz-item-left">
                            <div class="quiz-number quiz-number-animal">{{ $index + 1 }}</div>
                            <div>
                                <div class="quiz-question-text">{{ \Illuminate\Support\Str::limit($quiz->question, 80) }}</div>
                                <div class="options-preview">
                                    <span class="option-bubble {{ $quiz->option_1 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_1 }}</span>
                                    <span class="option-bubble {{ $quiz->option_2 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_2 }}</span>
                                    <span class="option-bubble {{ $quiz->option_3 === $quiz->correct_answer ? 'correct' : '' }}">{{ $quiz->option_3 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="quiz-item-right">
                            @if(!empty($quiz->image))
                                <span class="quiz-pill pill-image"><i class="fa-regular fa-image"></i> Img</span>
                            @endif
                            <span class="quiz-pill pill-points">{{ $quiz->progress_point ?? 10 }} pts</span>
                            <button type="button" class="btn-edit-sm" onclick="openEditModal({{ $quiz->id }})" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ url('/delete-quiz/' . $quiz->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus soal ini?');" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn-delete-sm" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

</div>

<!-- ===== ADD / EDIT MODAL ===== -->
<div class="modal-overlay" id="quizModal">
    <div class="modal-content">
        <h2 id="modalTitle">Add New Question</h2>

        <form action="{{ route('add.quiz') }}" method="POST" id="quizForm" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="category" id="selectedCategory" value="Literacy">

            <div class="category-group">
                <button type="button" class="category-btn active" data-cat="Literacy" onclick="selectMainCategory('Literacy')">
                    <i class="fa-solid fa-book-open"></i> Literacy
                </button>

                <button type="button" class="category-btn" data-cat="Math" onclick="selectMainCategory('Math')">
                    <i class="fa-solid fa-calculator"></i> Math
                </button>

                <button type="button" class="category-btn" data-cat="Social" onclick="selectMainCategory('Social')">
                    <i class="fa-regular fa-heart"></i> Social
                </button>

                <button type="button" class="category-btn" data-cat="Animal" onclick="selectMainCategory('Animal')">
                    <i class="fa-solid fa-paw"></i> Animal
                </button>
            </div>

            <div class="sub-category-container" id="mathSubCategory">
                <div class="sub-category-title">Math Level / Number Lake</div>

                <div class="sub-category-group">
                    <button type="button" class="sub-category-btn active" data-sub="Math 1" onclick="selectSubCategory('Math 1')">
                        <i class="fa-solid fa-person-walking icon"></i>
                        <span class="level">Level 1</span>
                        <span class="desc">Counting</span>
                    </button>

                    <button type="button" class="sub-category-btn" data-sub="Math 2" onclick="selectSubCategory('Math 2')">
                        <i class="fa-solid fa-ferry icon"></i>
                        <span class="level">Level 2</span>
                        <span class="desc">More Counting</span>
                    </button>

                    <button type="button" class="sub-category-btn" data-sub="Math 3" onclick="selectSubCategory('Math 3')">
                        <i class="fa-solid fa-sailboat icon"></i>
                        <span class="level">Level 3</span>
                        <span class="desc">Addition</span>
                    </button>

                    <button type="button" class="sub-category-btn" data-sub="Math 4" onclick="selectSubCategory('Math 4')">
                        <i class="fa-solid fa-ship icon"></i>
                        <span class="level">Level 4</span>
                        <span class="desc">Subtraction</span>
                    </button>
                </div>
            </div>

            <div class="form-group" id="questionTextGroup">
                <label class="form-label">Question Text</label>
                <textarea
                    name="question"
                    id="quizQuestionText"
                    class="form-control"
                    placeholder="Contoh Literacy: What letter does Apple start with?"
                    required></textarea>

                <span class="form-helper">
                    Isi pertanyaan lengkap. Untuk soal berikutnya, buat pertanyaan baru seperti
                    "What letter does Ball start with?", "What letter does Cat start with?", dan seterusnya.
                </span>
            </div>

            <div class="form-row">
                <div class="form-group" id="audioUploadGroup">
                    <label class="form-label">Upload Audio (Optional)</label>
                    <input
                        type="file"
                        name="audio"
                        id="quizAudio"
                        class="form-control"
                        accept="audio/*"
                        style="padding: 10px;">

                    <span class="form-helper">
                        Hanya untuk kategori Literacy. Contoh audio pembacaan huruf/kata.
                    </span>

                    <div class="current-media" id="currentAudioInfo"></div>
                </div>

                <div class="form-group" id="imageUploadGroup" style="margin-top: 15px; display:none;">
                    <label class="form-label">Upload Image</label>
                    <input
                        type="file"
                        name="image"
                        id="quizImage"
                        class="form-control"
                        accept="image/*"
                        style="padding: 10px;"
                    >

                    <span class="form-helper">
                        Tambahkan foto hewan untuk kategori Animal. Akan ditampilkan pada halaman quiz.
                    </span>

                    <div class="current-media" id="currentImageInfo"></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Answer Options</label>

                <input
                    type="text"
                    name="option_1"
                    class="form-control"
                    style="margin-bottom: 10px;"
                    placeholder="Option 1, contoh: Kucing"
                    required>

                <input
                    type="text"
                    name="option_2"
                    class="form-control"
                    style="margin-bottom: 10px;"
                    placeholder="Option 2, contoh: Kelinci"
                    required>

                <input
                    type="text"
                    name="option_3"
                    class="form-control"
                    placeholder="Option 3, contoh: Ayam"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Correct Answer</label>

                <input
                    type="text"
                    name="correct_answer"
                    class="form-control"
                    placeholder="Harus sama dengan salah satu option. Contoh: A"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Hint (Optional)</label>

                <input
                    type="text"
                    name="hint"
                    class="form-control"
                    placeholder="Contoh: Listen carefully to the first sound.">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Correct Answer Message</label>

                    <input
                        type="text"
                        name="correct_message"
                        class="form-control"
                        value="Hebat!"
                        placeholder="Contoh: Hebat sekali!">
                </div>

                <div class="form-group">
                    <label class="form-label">Wrong Answer Message</label>

                    <input
                        type="text"
                        name="wrong_message"
                        class="form-control"
                        value="Yuk coba lagi!"
                        placeholder="Contoh: Salah, jawaban yang benar adalah A.">
                </div>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-check"></i> Save Quiz
                </button>

                <button type="button" class="btn-cancel" onclick="closeModal()">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const quizzesById = @json($quizzes->keyBy('id'));

    // ===== PANEL TOGGLE =====
    function togglePanel(name) {
        const body = document.getElementById('panel-' + name);
        const chevron = document.getElementById('chevron-' + name);

        body.classList.toggle('open');
        chevron.classList.toggle('rotated');
    }

    // Open all panels on load
    document.addEventListener('DOMContentLoaded', function() {
        ['literacy', 'math', 'social', 'animal'].forEach(function(name) {
            const body = document.getElementById('panel-' + name);
            const chevron = document.getElementById('chevron-' + name);
            if (body && chevron) {
                body.classList.add('open');
                chevron.classList.add('rotated');
            }
        });
    });

    // ===== MODAL HELPERS =====
    function setInputValue(selector, value) {
        const el = document.querySelector(selector);

        if (el) {
            el.value = value ?? '';
        }
    }

    function resetMediaInfo() {
        const audioInfo = document.getElementById('currentAudioInfo');
        const imageInfo = document.getElementById('currentImageInfo');

        audioInfo.classList.remove('active');
        audioInfo.innerHTML = '';

        imageInfo.classList.remove('active');
        imageInfo.innerHTML = '';
    }

    function openModal() {
        const modal = document.getElementById('quizModal');
        const form = document.getElementById('quizForm');

        modal.classList.add('active');

        form.action = "{{ route('add.quiz') }}";
        form.reset();

        document.getElementById('modalTitle').textContent = 'Add New Question';

        resetMediaInfo();
        selectMainCategory('Literacy');

        setInputValue('input[name="correct_message"]', 'Hebat!');
        setInputValue('input[name="wrong_message"]', 'Yuk coba lagi!');
    }

    function openEditModal(id) {
        const quiz = quizzesById[id];

        if (!quiz) return;

        const modal = document.getElementById('quizModal');
        const form = document.getElementById('quizForm');

        modal.classList.add('active');

        form.action = "{{ url('/edit-quiz') }}/" + quiz.id;

        document.getElementById('modalTitle').textContent = 'Edit Question';

        setInputValue('textarea[name="question"]', quiz.question);
        setInputValue('input[name="option_1"]', quiz.option_1);
        setInputValue('input[name="option_2"]', quiz.option_2);
        setInputValue('input[name="option_3"]', quiz.option_3);
        setInputValue('input[name="correct_answer"]', quiz.correct_answer);
        setInputValue('input[name="hint"]', quiz.hint || '');

        setInputValue('input[name="correct_message"]', quiz.correct_message || 'Hebat!');
        setInputValue('input[name="wrong_message"]', quiz.wrong_message || 'Yuk coba lagi!');

        resetMediaInfo();

        if (quiz.audio) {
            const audioInfo = document.getElementById('currentAudioInfo');
            audioInfo.classList.add('active');
            audioInfo.innerHTML = `
                <strong>Current audio:</strong> ${quiz.audio}<br>
                Upload audio baru hanya kalau mau mengganti audio lama.
            `;
        }

        if (quiz.category && quiz.category.startsWith('Math')) {
            selectMainCategory('Math');
            selectSubCategory(quiz.category);
        } else {
            selectMainCategory(quiz.category || 'Literacy');
        }
    }

    function closeModal() {
        document.getElementById('quizModal').classList.remove('active');
    }

    function selectMainCategory(category) {
        document.querySelectorAll('.category-btn').forEach(el => {
            el.classList.remove('active');
        });

        const btn = document.querySelector(`.category-btn[data-cat="${category}"]`);

        if (btn) {
            btn.classList.add('active');
        }

        const audioUploadGroup = document.getElementById('audioUploadGroup');
        const imageUploadGroup = document.getElementById('imageUploadGroup');

        if (category === 'Literacy') {
            audioUploadGroup.style.display = 'block';
        } else {
            audioUploadGroup.style.display = 'none';
        }

        const questionGroup = document.getElementById('questionTextGroup');
        const questionText = document.getElementById('quizQuestionText');
        const quizImage = document.getElementById('quizImage');

        if (category === 'Animal') {
            imageUploadGroup.style.display = 'block';
            quizImage.required = true;
            
            questionGroup.style.display = 'none';
            questionText.value = 'Pada Gambar Diatas, Hewan Apakah Itu ?';
        } else {
            imageUploadGroup.style.display = 'none';
            quizImage.required = false;
            
            questionGroup.style.display = 'block';
            if (questionText.value === 'Pada Gambar Diatas, Hewan Apakah Itu ?') {
                questionText.value = '';
            }
        }

        const subContainer = document.getElementById('mathSubCategory');

        if (category === 'Math') {
            subContainer.classList.add('active');

            const activeSub = document.querySelector('.sub-category-btn.active');

            if (activeSub) {
                document.getElementById('selectedCategory').value = activeSub.getAttribute('data-sub');
            } else {
                selectSubCategory('Math 1');
            }
        } else {
            subContainer.classList.remove('active');
            document.getElementById('selectedCategory').value = category;
        }

        const opt1 = document.querySelector('input[name="option_1"]');
        const opt2 = document.querySelector('input[name="option_2"]');
        const opt3 = document.querySelector('input[name="option_3"]');
        
        if (opt1 && opt2 && opt3) {
            if (category === 'Literacy') {
                opt1.placeholder = 'Option 1, contoh: A';
                opt2.placeholder = 'Option 2, contoh: B';
                opt3.placeholder = 'Option 3, contoh: C';
            } else if (category === 'Math') {
                opt1.placeholder = 'Option 1, contoh: 1';
                opt2.placeholder = 'Option 2, contoh: 2';
                opt3.placeholder = 'Option 3, contoh: 3';
            } else if (category === 'Social') {
                opt1.placeholder = 'Option 1, contoh: Berbagi';
                opt2.placeholder = 'Option 2, contoh: Menangis';
                opt3.placeholder = 'Option 3, contoh: Marah';
            } else if (category === 'Animal') {
                opt1.placeholder = 'Option 1, contoh: Kucing';
                opt2.placeholder = 'Option 2, contoh: Kelinci';
                opt3.placeholder = 'Option 3, contoh: Ayam';
            }
        }
    }

    function selectSubCategory(subCategory) {
        document.querySelectorAll('.sub-category-btn').forEach(el => {
            el.classList.remove('active');
        });

        const btn = document.querySelector(`.sub-category-btn[data-sub="${subCategory}"]`);

        if (btn) {
            btn.classList.add('active');
        }

        document.getElementById('selectedCategory').value = subCategory;
    }

    document.getElementById('quizModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    document.getElementById('quizForm').addEventListener('submit', function(e) {
        const opt1Input = document.querySelector('input[name="option_1"]');
        const opt2Input = document.querySelector('input[name="option_2"]');
        const opt3Input = document.querySelector('input[name="option_3"]');
        const correctInput = document.querySelector('input[name="correct_answer"]');

        const opt1 = opt1Input.value.trim().toLowerCase();
        const opt2 = opt2Input.value.trim().toLowerCase();
        const opt3 = opt3Input.value.trim().toLowerCase();
        const correct = correctInput.value.trim().toLowerCase();

        if (correct !== opt1 && correct !== opt2 && correct !== opt3) {
            e.preventDefault();
            alert('Jawaban yang benar harus sesuai dengan salah satu opsi (huruf besar/kecil diabaikan)!');
        } else {
            if (correct === opt1) correctInput.value = opt1Input.value.trim();
            else if (correct === opt2) correctInput.value = opt2Input.value.trim();
            else if (correct === opt3) correctInput.value = opt3Input.value.trim();
        }
    });
</script>

</body>
</html>
