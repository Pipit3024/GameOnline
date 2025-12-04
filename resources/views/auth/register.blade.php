<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar • Gamestore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin:0; padding:0; }
        body, html {
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            overflow: hidden;
        }

        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }

        .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 28px;
            width: 100%;
            max-width: 380px;
            padding: 2.6rem 2rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.12);
            text-align: center;
        }

        .title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 0 0 0.4rem 0;
        }
        .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        label {
            display: block;
            text-align: left;
            color: #374151;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        input {
            width: 100%;
            padding: 0.95rem 1.2rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            color: #1e293b;
            font-size: 0.98rem;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.15);
        }
        input::placeholder { color: #94a3b8; }

        .btn {
            width: 100%;
            padding: 1rem;
            background: #3b82f6;
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 25px rgba(59,130,246,0.25);
        }
        .btn:hover {
            background: #2563eb;
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(59,130,246,0.35);
        }

        .links {
            margin-top: 1.8rem;
            font-size: 0.9rem;
        }
        .links a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
        }
        .links a:hover { text-decoration: underline; }

        .footer {
            margin-top: 2rem;
            color: #94a3b8;
            font-size: 0.78rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1 class="title">Daftar Akun Baru</h1>
        <p class="subtitle">Isi data di bawah ini untuk bergabung</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama kamu">
            @error('name')
                <p class="text-red-500 text-sm text-left mb-2">{{ $message }}</p>
            @enderror

            <!-- Email -->
            <label class="mt-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="contoh@gmail.com">
            @error('email')
                <p class="text-red-500 text-sm text-left mb-2">{{ $message }}</p>
            @enderror

            <!-- Password -->
            <label class="mt-2">Password</label>
            <input type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            @error('password')
                <p class="text-red-500 text-sm text-left mb-2">{{ $message }}</p>
            @enderror

            <!-- Confirm Password -->
            <label class="mt-2">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang password">

            <button type="submit" class="btn mt-4">Daftar Sekarang</button>
        </form>

        <div class="links">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

        <div class="footer">
            © 2025 Gamestore. Dibuat dengan Laravel
        </div>
    </div>
</div>

</body>
</html> auth/register.blade.php