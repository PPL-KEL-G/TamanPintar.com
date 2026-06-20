<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #c7ebff;
            font-family: 'Nunito', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .card {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 35px 30px;
            color: white;
            text-decoration: none;
            display: block;
            box-shadow: 0 10px 25px rgba(0,0,0,0.03);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card:hover {
            transform: scale(1.03);
        }
        .card-bg-icon {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 100px;
            opacity: 0.12;
            pointer-events: none;
        }
        .progress-container {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            height: 14px;
            margin-top: 20px;
            margin-bottom: 8px;
        }
        .progress-bar {
            background-color: white;
            height: 14px;
            border-radius: 12px;
        }
        
        /* Sun Decoration */
        .sun-decor {
            position: absolute;
            top: -20px;
            right: 10px;
            font-size: 80px;
            color: #ffd700;
            z-index: -1;
            opacity: 0.8;
            animation: spin 60s linear infinite;
        }

        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* Cloud Decoration */
        .cloud-decor {
            position: absolute;
            font-size: 80px;
            color: white;
            z-index: -1;
            opacity: 0.8;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }

    </style>
</head>
<body class="relative overflow-x-hidden">

    <i class="fa-solid fa-sun sun-decor"></i>
    <i class="fa-solid fa-cloud cloud-decor" style="top: -10px; left: 5%;"></i>
    <i class="fa-solid fa-cloud cloud-decor" style="top: 15%; right: -20px; opacity: 0.5; font-size: 100px;"></i>

    @php
        function getProgressPercentage($category, $progresses, $totals) {
            $total = $totals[$category] ?? 0;
            if ($total == 0) return 0;
            
            if (!isset($progresses[$category])) return 0;
            $prog = $progresses[$category];
            
            return round(($prog->score / $total) * 100);
        }

        $litProg = getProgressPercentage('Literacy', $progresses ?? [], $totals ?? []);
        $mathProg = getProgressPercentage('Math', $progresses ?? [], $totals ?? []);
        $socProg = getProgressPercentage('Social', $progresses ?? [], $totals ?? []);
        $animProg = getProgressPercentage('Animal', $progresses ?? [], $totals ?? []);
    @endphp

    <!-- Header -->
    <div class="text-center py-10 pt-12">
        <h1 class="text-3xl md:text-4xl font-extrabold" style="color: #0b45d4;">
            Halo, {{ Auth::check() ? Auth::user()->name : session('nama_siswa', 'Pelajar') }} dari kelas {{ Auth::check() ? Auth::user()->kelas : session('kelas_siswa', '') }}! 👋
        </h1>
    </div>

    <!-- Card Grid -->
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 px-6 pb-12">

        <!-- Literacy Tree -->
        <a href="{{ route('literacy-tree') }}" class="card" style="background-color: #12c87b;">
            <i class="fa-solid fa-tree card-bg-icon"></i>
            <i class="fa-solid fa-book-open text-3xl mb-5"></i>
            <h2 class="text-3xl font-bold mb-2">Literacy Tree</h2>
            <p class="text-base font-medium mb-6">Learn letters and words with alphabet fruits!</p>

            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $litProg }}%"></div>
            </div>
            <p class="text-sm font-bold">Progress: {{ $litProg }}%</p>
        </a>

        <!-- Number Lake Journey -->
        <a href="{{ route('number-lake') }}" class="card" style="background-color: #38bdf8;">
            <i class="fa-solid fa-mountain-sun card-bg-icon"></i>
            <i class="fa-solid fa-calculator text-3xl mb-5"></i>
            <h2 class="text-3xl font-bold mb-2">Number Lake Journey</h2>
            <p class="text-base font-medium mb-6">Explore math levels and solve fun problems!</p>

            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $mathProg }}%"></div>
            </div>
            <p class="text-sm font-bold">Progress: {{ $mathProg }}%</p>
        </a>

        <!-- Friendship Garden -->
        <a href="{{ route('friendship-garden') }}" class="card" style="background-color: #fb366a;">
            <i class="fa-solid fa-house-chimney card-bg-icon"></i>
            <i class="fa-regular fa-heart text-3xl mb-5"></i>
            <h2 class="text-3xl font-bold mb-2">Friendship Garden</h2>
            <p class="text-base font-medium mb-6">Learn good manners and social skills!</p>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $socProg }}%"></div>
            </div>
            <p class="text-sm font-bold">Progress: {{ $socProg }}%</p>
        </a>

        <!-- Animal Quiz -->
        <a href="{{ route('animal-quiz') }}" class="card" style="background-color: #f59e0b;">
            <i class="fa-solid fa-hippo card-bg-icon"></i>
            <i class="fa-solid fa-rabbit text-3xl mb-5"></i>
            <h2 class="text-3xl font-bold mb-2">Animal Quiz</h2>
            <p class="text-base font-medium mb-6">Discover and learn about different animals!</p>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $animProg }}%"></div>
            </div>
            <p class="text-sm font-bold">Progress: {{ $animProg }}%</p>
        </a>

    </div>

    <!-- Logout -->
    <div class="text-center pb-8 mt-4">
        @if(Auth::check())
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 text-white px-8 py-3 rounded-full shadow hover:bg-red-600 transition-colors font-bold">
                    Logout Guru
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('logout.siswa') }}">
                @csrf
                <button class="bg-red-500 text-white px-8 py-3 rounded-full shadow hover:bg-red-600 transition-colors font-bold">
                    <i class="fa-solid fa-door-open mr-2"></i> Keluar
                </button>
            </form>
        @endif
    </div>

</body>
</html>