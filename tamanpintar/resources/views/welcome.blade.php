<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamanPintar.com</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(to bottom,#8fd3ff,#c7ecff);
        }

        .card{
            width:450px;
            background:white;
            border-radius:30px;
            padding:40px;
            text-align:center;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .logo{
            font-size:48px;
        }

        h1{
            color:#163fa3;
            margin-top:10px;
            font-size:42px;
        }

        .welcome{
            color:#2563eb;
            margin-bottom:30px;
            font-size:28px;
        }

        .label{
            font-size:28px;
            font-weight:bold;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:20px;
            border-radius:18px;
            border:4px solid #2563eb;
            font-size:24px;
            margin-bottom:25px;
        }

        .btn{
            width:100%;
            padding:20px;
            border:none;
            border-radius:20px;
            font-size:32px;
            font-weight:bold;
            cursor:pointer;
            color:white;
            background:linear-gradient(to right,#8bb8ff,#6bd5e8);
            transition:0.3s;
        }

        .btn:hover{
            transform:scale(1.03);
        }

        .separator{
            margin:25px 0;
            color:#666;
            font-size:22px;
        }

        .guru-btn{
            display:inline-block;
            padding:15px 35px;
            background:#eddcff;
            color:#7a00ff;
            text-decoration:none;
            border-radius:30px;
            font-weight:bold;
            font-size:22px;
            transition:0.3s;
        }

        .guru-btn:hover{
            background:#d8b4fe;
        }

    </style>
</head>
<body>

    <div class="card">

        <div class="logo">🎓</div>

        <h1>TamanPintar.com</h1>

        <div class="welcome">
            Selamat Datang!
        </div>

        <div class="label">
            Siapa nama kamu?
        </div>

        @if(session('error'))
            <div style="background: #ffe5e5; color: red; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-weight: bold; font-size: 18px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="/mulai-belajar" method="POST">
            @csrf

            <input
                type="text"
                name="nama"
                placeholder="Ketik nama kamu disini"
            >

            <button class="btn">
                Mulai Belajar! 🚀
            </button>
        </form>

        <div class="separator">
            Atau
        </div>

        <a href="{{ route('teacher.login') }}" class="guru-btn">
            👩‍🏫 Login Guru
        </a>

    </div>

</body>
</html>