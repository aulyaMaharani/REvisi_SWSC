<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - SWSC</title>
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #24294d; display: flex; justify-content: center; align-items: center; min-height: 100vh; color: white; margin: 0; }
        .box { width: 100%; max-width: 400px; padding: 40px; }
        input { width: 100%; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: none; box-sizing: border-box; }
        button { width: 100%; padding: 15px; background: white; color: #24294d; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .back { display: block; margin-top: 20px; color: white; text-align: center; text-decoration: none; font-size: 0.8em; opacity: 0.7; }
    </style>
</head>
<body>
    <div class="box">
        <h2>LUPA PASSWORD</h2>
        <p style="font-size: 0.9em; opacity: 0.8;">Masukkan email Anda untuk menerima link reset.</p>
        
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" placeholder="Email Terdaftar" required autofocus>
            <button type="submit">KIRIM LINK RESET</button>
        </form>
        <a href="{{ route('login') }}" class="back">Kembali ke Login</a>
    </div>
</body>
</html>