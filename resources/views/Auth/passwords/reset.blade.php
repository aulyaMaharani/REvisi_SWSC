<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password - SWSC</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #24294d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            box-sizing: border-box;
        }
        h2 { margin-bottom: 20px; text-transform: uppercase; }
        .input-group { margin-bottom: 20px; }
        .input-group input {
            width: 100%;
            padding: 15px;
            border-radius: 4px;
            border: none;
            box-sizing: border-box;
            font-size: 1em;
        }
        .btn {
            width: 100%;
            padding: 15px;
            background: white;
            color: #24294d;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            font-size: 1.1em;
        }
        .btn:hover { background: #eee; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Baru</h2>
        
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="input-group">
                <input type="email" name="email" value="{{ $email ?? old('email') }}" placeholder="Email Anda" required readonly>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password Baru" required autofocus>
            </div>

            <div class="input-group">
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password Baru" required>
            </div>

            <button type="submit" class="btn">SIMPAN PASSWORD</button>
        </form>
    </div>
</body>
</html>