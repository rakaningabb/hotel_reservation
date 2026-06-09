<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kha Hotel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome untuk Ikon Mata -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('assets/img/gambar regisdanlogin.png'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .form-control {
            border-radius: 10px 0 0 10px; /* Sisi kanan kotak agar pas dengan tombol mata */
            padding: 12px;
            background: rgba(255, 255, 255, 0.8);
        }
        /* Style khusus tombol mata agar menyatu dengan input */
        .input-group-text {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            border-left: none;
        }
        .btn-login {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
        }
        .btn-login:hover {
            background: #2e59d9;
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }
    </style>
</head>
<body>

<div class="login-card text-center">
    <h3 class="fw-bold mb-4" style="color: #333;">Login</h3>
    <form action="proses_login.php" method="POST">
        <div class="mb-3 text-start">
            <label class="form-label text-muted small fw-bold">Email</label>
            <input type="email" name="email" class="form-control" style="border-radius:10px;" placeholder="nama@email.com" required>
        </div>
        
        <div class="mb-4 text-start">
            <label class="form-label text-muted small fw-bold">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="********" required>
                <span class="input-group-text" id="toggleLoginPassword">
                    <i class="fa-solid fa-eye text-muted"></i>
                </span>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-secondary btn-sm px-3">← Kembali</a>
            <button type="submit" name="login" class="btn btn-primary btn-login">Login</button>
        </div>

        <div class="pt-3 border-top">
            <p class="mb-1 small text-muted">Belum punya akun?</p>
            <a href="register.php" class="fw-bold text-primary text-decoration-none">Daftar Sekarang</a>
        </div>
    </form>
</div>

<script>
    // Script Toggle Password Login
    const toggleLoginPassword = document.querySelector('#toggleLoginPassword');
    const loginPassword = document.querySelector('#loginPassword');

    toggleLoginPassword.addEventListener('click', function () {
        const type = loginPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        loginPassword.setAttribute('type', type);
        
        // Ganti ikon
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>