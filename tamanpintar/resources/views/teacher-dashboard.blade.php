<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f3e8ff; /* light purple background from screenshot */
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: 20px;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-avatar {
            width: 65px;
            height: 65px;
            background: #f3e8ff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #9333ea;
            font-size: 26px;
        }

        .header-titles h1 {
            color: #1e293b;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header-titles p {
            color: #64748b;
            font-size: 16px;
        }

        .header-right {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-logout {
            background: #ef4444;
            color: white;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .tab {
            flex: 1;
            padding: 20px;
            text-align: center;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: 0.2s;
            text-decoration: none;
        }

        .tab-active {
            background: #9333ea;
            color: white;
        }

        .tab-inactive {
            background: white;
            color: #475569;
        }

        .tab-inactive:hover {
            background: #f8fafc;
        }

        /* Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            border-radius: 20px;
            padding: 30px 25px;
            color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .stat-card-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .stat-card-value {
            font-size: 52px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-card-subtitle {
            font-size: 15px;
            opacity: 0.9;
        }

        .bg-literacy { background: #10b981; }
        .bg-math { background: #38bdf8; }
        .bg-social { background: #fb7185; }
        .bg-animal { background: #fb923c; }

        /* Table Section */
        .table-section {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .table-section h2 {
            color: #1e293b;
            margin-bottom: 30px;
            font-size: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: center;
            color: #475569;
            font-weight: 700;
            padding: 15px;
            border-bottom: 2px solid #f1f5f9;
            font-size: 16px;
        }
        
        th:first-child {
            text-align: left;
        }

        td {
            padding: 20px 15px;
            text-align: center;
            border-bottom: 1px solid #f8fafc;
            vertical-align: middle;
        }
        
        td:first-child {
            text-align: left;
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
            color: #1e293b;
            font-size: 16px;
        }

        .student-avatar {
            font-size: 30px;
        }

        .score-pill {
            padding: 8px 25px;
            border-radius: 20px;
            font-weight: 700;
            display: inline-block;
            font-size: 15px;
        }

        .pill-literacy { background: #d1fae5; color: #059669; }
        .pill-math { background: #e0f2fe; color: #0284c7; }
        .pill-social { background: #ffe4e6; color: #e11d48; }
        .pill-animal { background: #ffedd5; color: #c2410c; }
        .pill-overall { background: #f3e8ff; color: #7e22ce; }

    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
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

    <!-- Tabs -->
    <div class="tabs">
        <a href="{{ route('teacher.dashboard') }}" class="tab tab-active">
            <i class="fa-solid fa-chart-simple"></i> Student Progress
        </a>
        <a href="{{ route('manage.quizzes') }}" class="tab tab-inactive">
            <i class="fa-regular fa-pen-to-square"></i> Manage Quizzes
        </a>
    </div>

    <!-- Stat Cards -->
    <div class="stats-grid">
        <div class="stat-card bg-literacy">
            <div class="stat-card-title">
                <i class="fa-solid fa-book-open"></i> Literacy
            </div>
            <div class="stat-card-value">{{ $classAverages['Literacy'] }}%</div>
            <div class="stat-card-subtitle">Class Average</div>
        </div>
        <div class="stat-card bg-math">
            <div class="stat-card-title">
                <i class="fa-solid fa-calculator"></i> Math
            </div>
            <div class="stat-card-value">{{ $classAverages['Math'] }}%</div>
            <div class="stat-card-subtitle">Class Average</div>
        </div>
        <div class="stat-card bg-social">
            <div class="stat-card-title">
                <i class="fa-regular fa-heart"></i> Social
            </div>
            <div class="stat-card-value">{{ $classAverages['Social'] }}%</div>
            <div class="stat-card-subtitle">Class Average</div>
        </div>
        <div class="stat-card bg-animal">
            <div class="stat-card-title">
                <i class="fa-solid fa-rabbit"></i> Animal
            </div>
            <div class="stat-card-value">{{ $classAverages['Animal'] }}%</div>
            <div class="stat-card-subtitle">Class Average</div>
        </div>
    </div>

    <!-- Manage Students Section -->
    <div class="table-section" style="margin-bottom: 30px;">
        <h2>Tambahkan Siswa Baru</h2>
        
        @if(session('success'))
            <div style="background: #d1fae5; color: #059669; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #ffe4e6; color: #e11d48; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('add.student') }}" method="POST" style="display: flex; gap: 15px; align-items: flex-end;">
            @csrf
            <div style="flex: 1;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Nama Lengkap</label>
                <input type="text" name="name" required style="width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #e2e8f0; font-size: 16px;">
            </div>
            <div style="flex: 1;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Umur (Maks 10 Tahun)</label>
                <input type="number" name="age" max="10" style="width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #e2e8f0; font-size: 16px;">
            </div>
            <div style="flex: 1;">
                <label style="display: block; font-weight: bold; margin-bottom: 8px;">Jenis Kelamin</label>
                <select name="gender" style="width: 100%; padding: 12px; border-radius: 10px; border: 2px solid #e2e8f0; font-size: 16px;">
                    <option value="">Pilih...</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn" style="background: #9333ea; color: white; padding: 12px 25px;">
                    <i class="fa-solid fa-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="table-section">
        <h2>Daftar Siswa Terdaftar</h2>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Umur</th>
                        <th>Literacy</th>
                        <th>Math</th>
                        <th>Social</th>
                        <th>Animal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>
                            <div class="student-avatar">{{ $student->gender == 'Perempuan' ? '👧🏻' : '👦🏽' }}</div>
                            {{ $student->name }}
                        </td>
                        <td>{{ $student->age ?? '-' }} Tahun</td>
                        <td>
                            <span class="score-pill pill-literacy">{{ $studentProgresses[$student->name]['Literacy'] }}%</span>
                        </td>
                        <td>
                            <span class="score-pill pill-math">{{ $studentProgresses[$student->name]['Math'] }}%</span>
                        </td>
                        <td>
                            <span class="score-pill pill-social">{{ $studentProgresses[$student->name]['Social'] }}%</span>
                        </td>
                        <td>
                            <span class="score-pill pill-animal">{{ $studentProgresses[$student->name]['Animal'] }}%</span>
                        </td>
                        <td>
                            <form action="{{ route('delete.student', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus siswa ini?');">
                                @csrf
                                <button type="submit" class="score-pill pill-social" style="border: none; cursor: pointer;">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                
                @if($students->isEmpty())
                <tr>
                    <td colspan="7" style="text-align: center; color: #64748b; padding: 30px;">
                        Belum ada siswa yang terdaftar.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        </div>
    </div>

</div>

</body>
</html>
