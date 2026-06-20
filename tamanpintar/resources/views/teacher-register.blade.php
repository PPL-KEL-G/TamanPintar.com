<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Nunito', Arial, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(
                135deg,
                #b026ff,
                #5f3bff
            );
            padding:30px 0;
        }

        .register-card{
            width:420px;
            max-width:92%;
            background:#ffffff;
            border-radius:24px;
            padding:36px 32px;
            box-shadow:0 20px 50px rgba(0,0,0,0.2);
        }

        .icon-box{
            width:64px;
            height:64px;
            background:#f3e8ff;
            border-radius:50%;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:0 auto 20px;
            font-size:28px;
        }

        h1{
            text-align:center;
            font-size:26px;
            color:#1e293b;
            margin-bottom:6px;
            font-weight:800;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            font-size:14px;
            margin-bottom:28px;
            font-weight:600;
        }

        .label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            font-weight:700;
            color:#1e293b;
        }

        .input-box{
            width:100%;
            padding:12px 16px;
            border:2px solid #e2e8f0;
            border-radius:12px;
            margin-bottom:18px;
            font-size:14px;
            outline:none;
            transition:0.2s;
            background:#f8fafc;
            font-family:inherit;
            color:#1e293b;
        }

        .input-box::placeholder{
            color:#94a3b8;
        }

        .input-box:focus{
            border-color:#9333ea;
            box-shadow:0 0 0 3px rgba(147,51,234,0.1);
            background:#fff;
        }

        .register-btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:linear-gradient(
                135deg,
                #9333ea,
                #7c3aed
            );
            color:white;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            margin-bottom:14px;
            transition:all 0.25s;
            box-shadow:0 4px 16px rgba(147,51,234,0.3);
            font-family:inherit;
        }

        .register-btn:hover{
            transform:translateY(-2px);
            box-shadow:0 6px 24px rgba(147,51,234,0.45);
        }

        .login-link{
            text-align:center;
            display:block;
            font-size:13px;
            color:#64748b;
            text-decoration:none;
            font-weight:600;
            margin-bottom:14px;
        }

        .login-link span{
            color:#9333ea;
            font-weight:700;
        }

        .login-link:hover span{
            text-decoration:underline;
        }

        .back-btn{
            display:flex;
            justify-content:center;
            align-items:center;
            width:100%;
            padding:12px;
            background:#f1f5f9;
            border-radius:12px;
            text-decoration:none;
            color:#475569;
            font-size:14px;
            font-weight:700;
            transition:0.2s;
        }

        .back-btn:hover{
            background:#e2e8f0;
        }

        .error-box{
            background:#fef2f2;
            color:#dc2626;
            padding:12px 16px;
            border-radius:12px;
            margin-bottom:18px;
            font-size:13px;
            font-weight:600;
            border-left:4px solid #ef4444;
        }

        .helper-text{
            font-size:11px;
            color:#94a3b8;
            margin-top:-12px;
            margin-bottom:18px;
            padding-left:4px;
            font-weight:600;
        }

    </style>

</head>
<body>

    <div class="register-card">

        <div class="icon-box">
            📝
        </div>

        <h1>Teacher Register</h1>

        <div class="subtitle">
            Create an account to manage your students
        </div>

        @if($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="/teacher-register">

            @csrf

            <label class="label">
                Name
            </label>

            <input
                type="text"
                name="name"
                class="input-box"
                placeholder="Enter full name"
                value="{{ old('name') }}"
                required
            >

            <label class="label">
                Kode Kelas
            </label>

            <input
                type="text"
                name="kode_kelas"
                class="input-box"
                placeholder="Masukkan kode kelas dari admin"
                value="{{ old('kode_kelas') }}"
                required
            >

            <div class="helper-text">
                Dapatkan kode kelas dari admin sekolah. Contoh: TKTMNPNTRAA
            </div>

            <label class="label">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="input-box"
                placeholder="Enter email"
                value="{{ old('email') }}"
                required
            >

            <label class="label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="input-box"
                placeholder="Enter password (min 8 characters)"
                required
            >

            <label class="label">
                Confirm Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                class="input-box"
                placeholder="Confirm password"
                required
            >

            <button type="submit" class="register-btn">
                Register
            </button>

        </form>

        <a href="/teacher-login" class="login-link">
            Already have an account? <span>Login here</span>
        </a>

        <a href="/" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</body>
</html>
