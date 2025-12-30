<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bank Sampah SWSC</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #24294d; 
            color: white;
            overflow: hidden;
        }

        /* Container ini yang menjaga agar form tetap di tengah dan tidak melebar */
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            box-sizing: border-box;
        }

        .header {
            margin-bottom: 30px;
            font-size: 2.2em;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
            text-transform: uppercase;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 4px;
            background-color: #ffffff;
            color: #333;
            font-size: 1em;
            box-sizing: border-box;
        }

        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9em;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 8px;
            cursor: pointer;
        }

        .forgot-password a {
            color: #ffffff;
            text-decoration: none;
            opacity: 0.8;
            cursor: pointer;
        }

        .forgot-password a:hover {
            opacity: 1;
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background-color: #ffffff;
            color: #24294d;
            border: none;
            border-radius: 4px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background-color: #e0e0e0;
        }

        /* --- CSS MODAL POP-UP --- */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 9999; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.7); 
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: #24294d;
            margin: 10% auto;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.2);
            width: 90%;
            max-width: 380px;
            border-radius: 8px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .close-btn {
            position: absolute;
            right: 15px;
            top: 10px;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }

        .modal-header {
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            BANK SAMPAH<br>SWSC
        </div>

        {{-- Pesan Status (Jika ada) --}}
        @if (session('status'))
            <div style="background:#00c851; padding:12px; border-radius:4px; margin-bottom:15px; font-size:0.9em;">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div style="background:#ff4444; padding:12px; border-radius:4px; margin-bottom:15px; font-size:0.9em;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}"> 
            @csrf 
            <div class="input-group">
                <input type="email" name="email" placeholder="email" required autofocus>
            </div>
            
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <div class="login-options">
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" style="cursor:pointer">Remember me</label>
                </div>
                
                <div class="forgot-password">
                    <a onclick="showResetModal()">Lupa Password?</a>
                </div>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

    <div id="resetModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="hideResetModal()">&times;</span>
            <div class="modal-header">Reset Password</div>
            <p style="font-size: 0.9em; opacity: 0.8; text-align: center; margin-bottom: 20px;">
                Masukkan email Anda untuk mendapatkan link reset password.
            </p>
            
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="input-group">
                    <input type="email" name="email" placeholder="Masukkan Email Anda" required>
                </div>
                <button type="submit" class="login-btn" style="background-color: #fff; color: #24294d;">
                    Kirim Link Reset
                </button>
            </form>
        </div>
    </div>

    <script>
        function showResetModal() {
            document.getElementById('resetModal').style.display = 'block';
        }

        function hideResetModal() {
            document.getElementById('resetModal').style.display = 'none';
        }

        // Menutup modal jika user klik di luar kotak modal
        window.onclick = function(event) {
            var modal = document.getElementById('resetModal');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>